@extends('layouts/contentNavbarLayout')
@section('title', 'Productos')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-semibold mb-0">Productos / Serviciossssssss</h4>
  </div>

  <div class="card mb-4">
    <div class="card-body py-3">
      <form method="GET" action="{{ url()->current() }}" class="row">
        <div class="col-md-6">
          <div class="d-flex align-items-center gap-2">
            <div class="input-group flex-grow-1">
              <span class="input-group-text"><i class="icon-base bx bx-search"></i></span>
              <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Buscar mi producto...">
              <button class="btn btn-primary" type="submit">Buscar</button>
            </div>
            <a href="{{ url()->current() }}" class="btn btn-outline-secondary">Limpiar</a>
          </div>
        </div>
      </form>
    </div>
  </div>

  <div class="card">
    <div class="card-body px-0 pb-0">
      <div class="table-responsive px-4">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-dark">
            <tr>
              <th class="text-center py-3" style="width:50px;">N°</th>
              <th class="text-center py-3">Emprendimiento</th>
              <th class="text-center py-3">Nombre</th>
              <th class="text-center py-3">Categoría</th>
              <th class="text-center py-3">Tipo Venta</th>
              <th class="text-center py-3">Precio</th>
              <th class="text-center py-3" style="width:80px;">Foto</th>
              <th class="text-center py-3" style="width:150px;">Acción</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($productos as $producto)
            <tr>
              <td class="text-center fw-medium py-3">{{ $producto->id }}</td>
              <td class="text-center py-3">{{ $producto->user?->nombre_comercio ?? $producto->user?->nombres }}</td>
              <td class="text-center py-3">{{ $producto->nombre }}</td>
              <td class="text-center py-3">{{ $producto->categoria->nombre ?? '—' }}</td>
              <td class="text-center py-3">
                @if ($producto->tipo_venta == 'estandar')
                  <span class="badge bg-success">Estándar</span>
                @else
                  <span class="badge bg-warning">A tratar</span>
                @endif
              </td>
              <td class="text-center py-3">
                @if ($producto->tipo_venta == 'estandar' && $producto->precio)
                  S/ {{ number_format($producto->precio, 2) }}
                @else
                  <span class="text-muted">—</span>
                @endif
              </td>
              <td class="text-center py-3">
                @if ($producto->imagen)
                  <img src="{{ asset('storage/' . $producto->imagen) }}" style="width:40px;height:40px;object-fit:contain;border-radius:4px;">
                @else
                  <span class="text-muted">—</span>
                @endif
              </td>
              <td class="text-center py-3">
                <div class="d-flex gap-2 justify-content-center">
                  <a href="{{ route('productos.show', $producto->id) }}" class="btn btn-sm btn-icon btn-outline-info" title="Ver">
                    <i class="icon-base bx bx-show"></i>
                  </a>
                  <a href="{{ route('productos.edit', $producto->id) }}" class="btn btn-sm btn-icon btn-outline-primary" title="Editar">
                    <i class="icon-base bx bx-edit-alt"></i>
                  </a>
                  <a href="javascript:void(0);" class="btn btn-sm btn-icon btn-outline-danger btn-delete" title="Eliminar" data-id="{{ $producto->id }}" data-name="{{ $producto->nombre }}">
                    <i class="icon-base bx bx-trash"></i>
                  </a>
                </div>
              </td>
            </tr>
            @endforeach
            @if ($productos->isEmpty())
            <tr>
              <td colspan="8" class="text-center text-muted py-4">No hay productos registrados.</td>
            </tr>
            @endif
          </tbody>
        </table>
      </div>
    </div>
    <div class="d-flex justify-content-between align-items-center px-4 pb-3 pt-3 border-top">
      <small class="text-muted">
        Mostrando {{ $productos->firstItem() }}-{{ $productos->lastItem() }} de {{ $productos->total() }} resultados
      </small>
      {{ $productos->appends(request()->query())->links('pagination::bootstrap-4') }}
    </div>
  </div>
@endsection

@section('scripts')
<script>
  $(document).on('click', '.btn-delete', function() {
    const id = $(this).data('id');
    const name = $(this).data('name');

    Swal.fire({
      title: '¿Eliminar producto?',
      text: `Se eliminará "${name}"`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#dc3545',
      cancelButtonColor: '#6c757d',
      confirmButtonText: 'Sí, eliminar',
      cancelButtonText: 'Cancelar'
    }).then((result) => {
      if (result.isConfirmed) {
        axios.delete(`/productos/${id}`)
          .then(function(response) {
            Swal.fire({
              title: 'Eliminado',
              text: response.data.message || 'Producto eliminado correctamente.',
              icon: 'success',
              draggable: true
            });
            setTimeout(() => location.reload(), 1500);
          })
          .catch(function(error) {
            Swal.fire({
              title: 'Error',
              text: error.response?.data?.message || 'No se pudo eliminar el producto',
              icon: 'error',
              draggable: true
            });
          });
      }
    });
  });
</script>
@endsection
