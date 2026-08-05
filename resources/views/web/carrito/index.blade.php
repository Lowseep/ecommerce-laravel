@extends('layouts/landingLayout')

@section('title', 'Carrito de Compras')

@section('content')
  <section class="py-5" style="background:#f5f5f9;">
    <div class="container-xxl">

      <div class="text-center mb-4">
        <h2 class="fw-bold">Carrito de Compras</h2>
      </div>

      @if (session('success'))
        <div class="uk-alert-success uk-border-rounded" uk-alert>
          <a href="#" uk-close class="uk-alert-close"></a>
          <p class="mb-0">{{ session('success') }}</p>
        </div>
      @endif

      @if ($items->isEmpty())
        <div class="card border-0 shadow-sm">
          <div class="card-body text-center py-5">
            <i class="icon-base bx bx-cart fs-1 text-body-secondary mb-3 d-block"></i>
            <h5 class="text-body-secondary">Tu carrito está vacío</h5>
            <p class="text-muted mb-3">Agrega productos desde el catálogo.</p>
            <a href="{{ route('catalogo') }}" class="btn btn-primary">Ver Catálogo</a>
          </div>
        </div>
      @else
        <div class="card border-0 shadow-sm">
          <div class="table-responsive">
            <table class="table table align-middle mb-0">
              <thead>
                <tr>
                  <th>Producto</th>
                  <th>Precio</th>
                  <th>Cantidad</th>
                  <th>Subtotal</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                @foreach ($items as $item)
                  <tr>
                    <td>
                      <div class="d-flex align-items-center gap-3">
                        @if ($item->producto->imagen)
                          <img src="{{ asset('storage/' . $item->producto->imagen) }}" alt="{{ $item->producto->nombre }}" style="width:60px;height:60px;object-fit:cover;border-radius:8px;">
                        @else
                          <div class="d-flex align-items-center justify-content-center bg-light" style="width:60px;height:60px;border-radius:8px;">
                            <i class="icon-base bx bx-image-alt fs-4 text-body-secondary"></i>
                          </div>
                        @endif
                        <div>
                          <a href="{{ route('catalogo.show', $item->producto->id) }}" class="fw-semibold text-decoration-none">{{ $item->producto->nombre }}</a>
                        </div>
                      </div>
                    </td>
                    <td>S/ {{ number_format($item->producto->precio, 2) }}</td>
                    <td>
                      <form action="{{ route('carrito.actualizar', $item->producto->id) }}" method="POST" class="d-flex align-items-center gap-1">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="producto_id" value="{{ $item->producto->id }}">
                        <input type="number" name="cantidad" value="{{ $item->cantidad }}" min="1" class="form-control form-control-sm" style="width:70px;">
                        <button type="submit" class="btn btn-sm btn-outline-primary"><i class="icon-base bx bx-refresh"></i></button>
                      </form>
                    </td>
                    <td class="fw-bold">S/ {{ number_format($item->producto->precio * $item->cantidad, 2) }}</td>
                    <td>
                      <form action="{{ route('carrito.eliminar', $item->producto->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="producto_id" value="{{ $item->producto->id }}">
                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="icon-base bx bx-trash"></i></button>
                      </form>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>

        <div class="d-flex justify-content-end mt-4">
          <div class="card border-0 shadow-sm" style="min-width:300px;">
            <div class="card-body">
              <div class="d-flex justify-content-between mb-3">
                <span class="fw-semibold">Total:</span>
                <span class="fw-bold fs-5 text-primary">S/ {{ number_format($total, 2) }}</span>
              </div>
              <a href="{{ route('catalogo') }}" class="btn btn-outline-primary w-100 mb-2">Seguir comprando</a>
              @auth
                <button class="btn btn-primary w-100" disabled>Ir a pagar</button>
              @else
                <a href="{{ route('login') }}" class="btn btn-primary w-100">Inicia sesión para pagar</a>
              @endauth
            </div>
          </div>
        </div>
      @endif

    </div>
  </section>
@endsection
