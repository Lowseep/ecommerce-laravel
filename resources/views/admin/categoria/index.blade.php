@extends('layouts/contentNavbarLayout')
@section('title', 'Categorias')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-semibold mb-0">Categorías</h4>
    <a href="{{ route('categorias.create') }}" class="btn btn-primary">
      <i class="icon-base bx bx-plus me-1"></i> Agregar
    </a>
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
        <table class="table table-hover align-middle mb-0" id="categoriasTable">
          <thead class="table-dark">
            <tr>
              <th class="text-center py-3 w-col-cat-num">N°</th>
              <th class="text-center py-3">Nombre</th>
              <th class="text-center py-3 w-col-cat-accion">Acción</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($categorias as $categoria)
            <tr>
              <td class="text-center fw-medium py-3 w-col-cat-num">{{ $categoria->id }}</td>
              <td class="text-center fw-medium py-3">{{ $categoria->nombre }}</td>
              <td class="text-center py-3 w-col-cat-accion">
                <div class="d-flex gap-2 justify-content-center">
                  <a href="{{ route('categorias.edit', $categoria->id) }}" class="btn btn-sm btn-icon btn-outline-primary" title="Editar">
                    <i class="icon-base bx bx-edit-alt"></i>
                  </a>
                  <a href="javascript:void(0);" class="btn btn-sm btn-icon btn-outline-danger btn-delete" title="Eliminar" data-id="{{ $categoria->id }}" data-name="{{ $categoria->nombre }}">
                    <i class="icon-base bx bx-trash"></i>
                  </a>
                </div>
              </td>
            </tr>
            @endforeach
            @if ($categorias->isEmpty())
            <tr>
              <td colspan="3" class="text-center text-muted py-4">No hay categorías registradas.</td>
            </tr>
            @endif
          </tbody>
        </table>
      </div>
    </div>
    <div class="d-flex justify-content-between align-items-center px-4 pb-3 pt-3 border-top">
      <small class="text-muted">
        Mostrando {{ $categorias->firstItem() }}-{{ $categorias->lastItem() }} de {{ $categorias->total() }} resultados
      </small>
      {{ $categorias->appends(request()->query())->links('pagination::bootstrap-4') }}
    </div>
  </div>
@endsection

@section('scripts')
<script>
  $(document).on('click', '.btn-delete', function() {
    const id = $(this).data('id');
    const name = $(this).data('name');

    Swal.fire({
      title: '¿Eliminar categoría?',
      text: `Se eliminará "${name}"`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#dc3545',
      cancelButtonColor: '#6c757d',
      confirmButtonText: 'Sí, eliminar',
      cancelButtonText: 'Cancelar'
    }).then((result) => {
      if (result.isConfirmed) {
        axios.delete(`/categorias/${id}`)
          .then(function(response) {
            Swal.fire({
              title: 'Eliminado',
              text: response.data.message || 'Categoría eliminada correctamente.',
              icon: 'success',
              draggable: true
            });
            setTimeout(() => location.reload(), 1500);
          })
          .catch(function(error) {
            Swal.fire({
              title: 'Error',
              text: error.response?.data?.message || 'No se pudo eliminar la categoría',
              icon: 'error',
              draggable: true
            });
          });
      }
      });
  });

</script>
@endsection
