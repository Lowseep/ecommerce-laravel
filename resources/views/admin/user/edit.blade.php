@extends('layouts/contentNavbarLayout')
@section('title', 'Negocios')

@section('content')
  <h4 class="mb-4 fw-semibold">Editar Negocio</h4>

  <div class="card">
    <form id="formUser" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <h5 class="card-header">Datos de Contacto</h5>
      <div class="card-body">
        <div class="row g-4">
          <div class="col-md-6">
            <label class="form-label">Nombre de contacto <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="nombres" value="{{ $user->nombres }}" data-validation="required">
          </div>
          <div class="col-md-6">
            <label class="form-label">Correo electrónico <span class="text-danger">*</span></label>
            <input type="email" class="form-control" name="correo" value="{{ $user->correo }}" data-validation="email">
          </div>
          <div class="col-md-6">
            <label class="form-label">Cambiar contraseña</label>
            <input type="password" class="form-control" name="password" placeholder="Dejar vacío para mantener la actual">
          </div>
          <div class="col-md-6">
            <label class="form-label">DNI</label>
            <input type="text" class="form-control" name="dni" value="{{ $user->dni }}" data-validation="length" data-validation-length="min8 max8" inputmode="numeric">
          </div>
          <div class="col-md-6">
            <label class="form-label">Nombre del comercio</label>
            <input type="text" class="form-control" name="nombre_comercio" value="{{ $user->nombre_comercio }}" placeholder="Nombre con el que te ubicarán tus clientes" data-validation="required">
          </div>
          <div class="col-md-6">
            <label class="form-label">Teléfono</label>
            <input type="text" class="form-control" name="telefono" value="{{ $user->telefono }}" data-validation="required" inputmode="numeric">
          </div>
          <div class="col-12">
            <label class="form-label">Breve descripción</label>
            <textarea class="form-control" name="descripcion" rows="3" data-validation="required">{{ $user->descripcion }}</textarea>
          </div>
        </div>
      </div>

      <hr class="my-0">
      <h5 class="card-header">Redes Sociales</h5>
      <div class="card-body">
        <div class="row g-4">
          <div class="col-md-4">
            <label class="form-label">Facebook (link)</label>
            <input type="url" class="form-control" name="facebook" value="{{ $user->facebook }}" placeholder="https://facebook.com/tu-pagina" data-validation="url" data-validation-optional="true">
          </div>
          <div class="col-md-4">
            <label class="form-label">Instagram (link)</label>
            <input type="url" class="form-control" name="instagram" value="{{ $user->instagram }}" placeholder="https://instagram.com/tu-pagina" data-validation="url" data-validation-optional="true">
          </div>
          <div class="col-md-4">
            <label class="form-label">Youtube (link)</label>
            <input type="url" class="form-control" name="youtube" value="{{ $user->youtube }}" placeholder="https://youtube.com/tu-canal" data-validation="url" data-validation-optional="true">
          </div>
        </div>
      </div>

      <hr class="my-0">
      <h5 class="card-header">Ubicación</h5>
      <div class="card-body">
        <div class="row g-4">
          <div class="col-md-4">
            <label class="form-label">País</label>
            <select class="form-control" name="pais" data-validation="required">
              <option value="">Seleccionar...</option>
              <option value="Perú" {{ $user->pais == 'Perú' ? 'selected' : '' }}>Perú</option>
              <option value="Argentina" {{ $user->pais == 'Argentina' ? 'selected' : '' }}>Argentina</option>
              <option value="Bolivia" {{ $user->pais == 'Bolivia' ? 'selected' : '' }}>Bolivia</option>
              <option value="Chile" {{ $user->pais == 'Chile' ? 'selected' : '' }}>Chile</option>
              <option value="Colombia" {{ $user->pais == 'Colombia' ? 'selected' : '' }}>Colombia</option>
              <option value="Ecuador" {{ $user->pais == 'Ecuador' ? 'selected' : '' }}>Ecuador</option>
              <option value="México" {{ $user->pais == 'México' ? 'selected' : '' }}>México</option>
              <option value="Paraguay" {{ $user->pais == 'Paraguay' ? 'selected' : '' }}>Paraguay</option>
              <option value="Uruguay" {{ $user->pais == 'Uruguay' ? 'selected' : '' }}>Uruguay</option>
              <option value="Venezuela" {{ $user->pais == 'Venezuela' ? 'selected' : '' }}>Venezuela</option>
              <option value="España" {{ $user->pais == 'España' ? 'selected' : '' }}>España</option>
              <option value="Estados Unidos" {{ $user->pais == 'Estados Unidos' ? 'selected' : '' }}>Estados Unidos</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Provincia</label>
            <input type="text" class="form-control" name="provincia" value="{{ $user->provincia }}" data-validation="required">
          </div>
          <div class="col-md-4">
            <label class="form-label">Distrito</label>
            <input type="text" class="form-control" name="distrito" value="{{ $user->distrito }}" data-validation="required">
          </div>
          <div class="col-12">
            <label class="form-label">Dirección o ubicación referencial</label>
            <textarea class="form-control" name="direccion" rows="2" data-validation="required">{{ $user->direccion }}</textarea>
          </div>
        </div>
      </div>

      <hr class="my-0">
      <h5 class="card-header">Logo</h5>
      <div class="card-body">
        <div class="d-flex flex-column align-items-center gap-3 text-center">
          @if ($user->logo)
            <img src="{{ asset('storage/' . $user->logo) }}" id="logo-preview" style="width:200px;height:200px;object-fit:contain;">
          @else
            <div id="logo-preview" class="rounded border d-flex align-items-center justify-content-center" style="width:200px;height:200px;background:#f8f9fa;">
              <i class="icon-base bx bx-image-alt fs-1 text-body-secondary"></i>
            </div>
          @endif
          <div>
            <label class="btn btn-outline-primary btn-sm">
              <i class="icon-base bx bx-upload me-1"></i> Cambiar imagen
              <input type="file" name="logo" accept="image/jpeg,image/png,image/jpg,image/webp"
                     class="d-none" id="logo-input">
            </label>
            <br>
            <small class="text-body-secondary">PNG, JPG o WEBP. Máx 2MB</small>
          </div>
        </div>
      </div>

      <div class="card-body">
        <div class="pt-3 border-top">
          <button type="submit" class="btn btn-primary me-2" id="btnSubmit">
            <i class="icon-base bx bx-save me-1"></i> Guardar cambios
          </button>
          <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
            <i class="icon-base bx bx-x me-1"></i> Cancelar
          </a>
        </div>
      </div>
    </form>
  </div>
@endsection

@section('scripts')
<script>
  document.getElementById('logo-input').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(event) {
        const preview = document.getElementById('logo-preview');
        preview.outerHTML = `<img src="${event.target.result}" id="logo-preview" style="width:200px;height:200px;object-fit:contain;">`;
      };
      reader.readAsDataURL(file);
    }
  });

  $('#formUser').submit(function(e) {
    if (e.isDefaultPrevented()) return;
    e.preventDefault();

    const $btn = $('#btnSubmit').prop('disabled', true);
    const originalHtml = $btn.html();
    $btn.html('<span class="spinner-border spinner-border-sm me-1"></span> Guardando...');

    const formData = new FormData(this);
    formData.append('_method', 'PUT');

    axios.post("{{ route('users.update', $user->id) }}", formData)
      .then(function(response) {
        Swal.fire({
          title: '¡Actualizado!',
          text: response.data.message || 'Usuario actualizado correctamente.',
          icon: 'success',
          draggable: true
        });
        setTimeout(function() {
          location.href = response.data.redirect || "{{ route('users.index') }}";
        }, 1500);
      })
      .catch(function(error) {
        const msg = error.response?.data?.message || 'Error al actualizar el usuario.';
        Swal.fire({ title: 'Error de validación', text: msg, icon: 'error', draggable: true });
      })
      .finally(function() {
        $('#btnSubmit').prop('disabled', false).html(originalHtml);
      });
  });
</script>
@endsection
