@extends('layouts/contentNavbarLayout')
@section('title', 'Negocios')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-semibold mb-0">Negocios</h4>
    <a href="{{ route('users.create') }}" class="btn btn-primary">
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
        <table class="table table-hover align-middle mb-0" id="usersTable">
          <thead class="table-dark">
            <tr>
              <th class="text-center py-3 w-col-num">N°</th>
              <th class="text-center py-3 w-col-nombre">Nombres</th>
              <th class="text-center py-3 w-col-correo">Correo</th>
              <th class="text-center py-3 w-col-comercio">Nombre Comercio</th>
              <th class="text-center py-3 w-col-tel">Teléfono</th>
              <th class="text-center py-3 w-col-estado">Estado</th>
              <th class="text-center py-3 w-col-fecha">Fecha Registro</th>
              <th class="text-center py-3 w-col-accion">Acción</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($usuarios as $user)
            <tr>
              <td class="text-center fw-medium py-3 w-col-num">{{ $user->id }}</td>
              <td class="text-center py-3 w-col-nombre">{{ $user->nombres }}</td>
              <td class="text-center py-3 w-col-correo">{{ $user->correo }}</td>
              <td class="text-center py-3 w-col-comercio">{{ $user->nombre_comercio ?? '—' }}</td>
              <td class="text-center py-3 w-col-tel">{{ $user->telefono ?? '—' }}</td>
              <td class="text-center py-3 w-col-estado">
                <div class="d-flex align-items-center justify-content-center gap-2">
                  @if ($user->estado == 1)
                    <span class="badge bg-success">Habilitado</span>
                  @else
                    <span class="badge bg-danger">Deshabilitado</span>
                  @endif
                  <a href="javascript:void(0);" class="text-body-secondary btn-toggle-estado" data-id="{{ $user->id }}" title="Cambiar estado">
                    <i class="icon-base bx bx-transfer-alt"></i>
                  </a>
                </div>
              </td>
              <td class="text-center py-3 w-col-fecha">{{ $user->created_at ? $user->created_at->format('d/m/Y') : '—' }}</td>
              <td class="text-center py-3 w-col-accion">
                <div class="d-flex gap-2 justify-content-center">
                  <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-icon btn-outline-primary" title="Editar">
                    <i class="icon-base bx bx-edit-alt"></i>
                  </a>
                  <a href="javascript:void(0);" class="btn btn-sm btn-icon btn-outline-danger btn-delete" title="Eliminar" data-id="{{ $user->id }}" data-name="{{ $user->nombres }}">
                    <i class="icon-base bx bx-trash"></i>
                  </a>
                </div>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
    <div class="d-flex justify-content-between align-items-center px-4 pb-3 pt-3 border-top">
      <small class="text-muted">
        Mostrando {{ $usuarios->firstItem() }}-{{ $usuarios->lastItem() }} de {{ $usuarios->total() }} resultados
      </small>
      {{ $usuarios->appends(request()->query())->links('pagination::bootstrap-4') }}
    </div>
  </div>
@endsection

@section('scripts')
<script>
  $(document).on('click', '.btn-delete', function() {
    const id = $(this).data('id');
    const name = $(this).data('name');

    Swal.fire({
      title: '¿Eliminar usuario?',
      text: `Se eliminará a "${name}"`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#dc3545',
      cancelButtonColor: '#6c757d',
      confirmButtonText: 'Sí, eliminar',
      cancelButtonText: 'Cancelar'
    }).then((result) => {
      if (result.isConfirmed) {
        axios.delete(`/users/${id}`)
          .then(function(response) {
            Swal.fire({
              title: 'Eliminado',
              text: response.data.message || 'Usuario eliminado correctamente.',
              icon: 'success',
              draggable: true
            });
            setTimeout(() => location.reload(), 1500);
          })
          .catch(function(error) {
            Swal.fire({
              title: 'Error',
              text: error.response?.data?.message || 'No se pudo eliminar el usuario',
              icon: 'error',
              draggable: true
            });
          });
      }
    });
  });

  $(document).on('click', '.btn-toggle-estado', function() {
    const id = $(this).data('id');

    axios.get(`/users/toggle-estado/${id}`)
      .then(function(response) {
        Swal.fire({
          title: 'Actualizado',
          text: response.data.message || 'Estado actualizado correctamente.',
          icon: 'success',
          draggable: true
        });
        setTimeout(() => location.reload(), 1200);
      })
      .catch(function(error) {
        Swal.fire({
          title: 'Error',
          text: error.response?.data?.message || 'No se pudo cambiar el estado',
          icon: 'error',
          draggable: true
        });
      });
  });

</script>
@endsection
