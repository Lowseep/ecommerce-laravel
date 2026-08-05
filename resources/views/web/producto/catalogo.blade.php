@extends('layouts/landingLayout')

@section('title', 'Catálogo de Productos')

@section('content')
  <section class="py-5" style="background:#f5f5f9;">
    <div class="container-xxl">

      <div class="text-center mb-4">
        <h2 class="fw-bold">Catálogo de Productos</h2>
        <p class="text-body-secondary">Explora todos los productos disponibles en nuestra plataforma.</p>
      </div>

      <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body py-3">
          <form method="GET" action="{{ route('catalogo') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
              <label class="form-label fw-medium small text-body-secondary">Buscar</label>
              <div class="input-group">
                <span class="input-group-text"><i class="icon-base bx bx-search"></i></span>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Nombre del producto o negocio...">
              </div>
            </div>
            <div class="col-md-3">
              <label class="form-label fw-medium small text-body-secondary">Categoría</label>
              <select name="categoria_id" class="form-select">
                <option value="">Todas</option>
                @foreach ($categorias as $cat)
                  <option value="{{ $cat->id }}" {{ request('categoria_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nombre }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label fw-medium small text-body-secondary">Tipo de venta</label>
              <select name="tipo_venta" class="form-select">
                <option value="">Todos</option>
                <option value="estandar" {{ request('tipo_venta') == 'estandar' ? 'selected' : '' }}>Estándar</option>
                <option value="a_tratar" {{ request('tipo_venta') == 'a_tratar' ? 'selected' : '' }}>A tratar</option>
              </select>
            </div>
            <div class="col-md-2 d-flex gap-2 align-items-end">
              <button type="submit" class="btn btn-primary flex-grow-1" style="height:38px;">Filtrar</button>
              <a href="{{ route('catalogo') }}" class="btn btn-outline-secondary" style="height:38px;" title="Limpiar">
                <i class="icon-base bx bx-reset"></i>
              </a>
            </div>
          </form>
        </div>
      </div>

      <div class="row g-4">
        @foreach ($productos as $producto)
          <div class="col-sm-6 col-lg-4 col-xl-3">
            <div class="card h-100 border-0 shadow-sm product-card">
              <div class="position-relative">
                @if ($producto->imagen)
                  <img src="{{ asset('storage/' . $producto->imagen) }}"
                       class="card-img-top"
                       alt="{{ $producto->nombre }}"
                       style="height:200px;object-fit:cover;">
                @else
                  <div class="d-flex align-items-center justify-content-center bg-light" style="height:200px;">
                    <i class="icon-base bx bx-image-alt fs-1 text-body-secondary"></i>
                  </div>
                @endif
                @if ($producto->tipo_venta == 'estandar')
                  <span class="badge bg-success position-absolute top-0 end-0 m-2">Estándar</span>
                @else
                  <span class="badge bg-warning position-absolute top-0 end-0 m-2">A tratar</span>
                @endif
              </div>
              <div class="card-body d-flex flex-column">
                <h6 class="card-title fw-semibold mb-1">{{ $producto->nombre }}</h6>
                <small class="text-body-secondary mb-2">
                  <i class="icon-base bx bx-store me-1"></i>{{ $producto->user?->nombre_comercio ?? $producto->user?->nombres ?? '—' }}
                </small>
                @if ($producto->categoria)
                  <span class="badge bg-label-info align-self-start mb-2">{{ $producto->categoria->nombre }}</span>
                @endif
                <p class="card-text text-body-secondary small flex-grow-1">{{ Str::limit($producto->descripcion, 80) }}</p>
                <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top">
                  @if ($producto->tipo_venta == 'estandar' && $producto->precio)
                    <span class="fw-bold text-primary fs-5">S/ {{ number_format($producto->precio, 2) }}</span>
                  @else
                    <span class="text-muted fst-italic">A convenir</span>
                  @endif
                  <div class="d-flex gap-1">
                    @if ($producto->tipo_venta == 'estandar' && $producto->precio)
                      <button type="button" class="btn btn-sm btn-outline-primary btn-agregar-carrito" data-id="{{ $producto->id }}" title="Agregar al carrito">
                        <i class="icon-base bx bx-cart-add"></i>
                      </button>
                    @endif
                    <a href="{{ route('catalogo.show', $producto->id) }}" class="btn btn-sm btn-primary">
                      Ver más <i class="icon-base bx bx-right-arrow-alt ms-1"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      @if ($productos->isEmpty())
        <div class="card border-0 shadow-sm">
          <div class="card-body text-center py-5">
            <i class="icon-base bx bx-search-alt fs-1 text-body-secondary mb-3 d-block"></i>
            <h5 class="text-body-secondary">No se encontraron productos</h5>
            <p class="text-muted mb-3">Intenta con otros términos de búsqueda o selecciona otra categoría.</p>
            <a href="{{ route('catalogo') }}" class="btn btn-outline-primary">Limpiar filtros</a>
          </div>
        </div>
      @endif

      @if ($productos->hasPages())
        <div class="d-flex justify-content-center mt-4">
          {{ $productos->links('pagination::bootstrap-4') }}
        </div>
      @endif

    </div>
  </section>

  <script>
    document.querySelectorAll('.btn-agregar-carrito').forEach(function(btn) {
      btn.addEventListener('click', function() {
        var productoId = this.dataset.id;
        var btn = this;

        fetch('{{ route("carrito.agregar") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
          },
          body: JSON.stringify({
            producto_id: productoId,
            cantidad: 1
          })
        })
        .then(function(response) { return response.json(); })
        .then(function(data) {
          UIkit.notification({
            message: '<i class="icon-base bx bx-check-circle me-1"></i>' + data.message,
            status: 'success',
            timeout: 2000
          });

          var badge = document.querySelector('#carrito-badge');
          if (badge) {
            badge.textContent = data.carrito_count;
            badge.style.display = 'inline';
          } else {
            var cartBtn = document.querySelector('.btn-carrito-nav');
            if (cartBtn) {
              var span = document.createElement('span');
              span.id = 'carrito-badge';
              span.className = 'position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary';
              span.style.cssText = 'font-size:0.6rem;';
              span.textContent = data.carrito_count;
              cartBtn.appendChild(span);
            }
          }
        });
      });
    });
  </script>
@endsection
