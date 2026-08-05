@extends('layouts/contentNavbarLayout')
@section('title', 'Negocios')

@section('content')
  <h4 class="mb-4 fw-semibold">Negocios</h4>

  <div class="card">
    <form id="formUser">
      @csrf

      <h5 class="card-header">Datos de Contacto</h5>
      <div class="card-body">
        <div class="row g-4">
          <div class="col-md-6">
            <label class="form-label">Nombre de contacto <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="nombres" placeholder="Nombre completo" data-validation="required"/>
          </div>
          <div class="col-md-6">
            <label class="form-label">Correo electrónico <span class="text-danger">*</span></label>
            <input type="email" class="form-control" name="correo" placeholder="correo@ejemplo.com" data-validation="required email"/>
          </div>
          <div class="col-md-6">
            <label class="form-label">Contraseña <span class="text-danger">*</span></label>
            <input type="password" class="form-control" name="password" placeholder="Mínimo 6 caracteres" data-validation="length" data-validation-length="min6"/>
          </div>
          <div class="col-md-6">
            <label class="form-label">DNI</label>
            <input type="text" class="form-control" name="dni" placeholder="12345678" inputmode="numeric" data-validation="length" data-validation-length="min8 max8">
          </div>
          <div class="col-md-6">
            <label class="form-label">Nombre del comercio</label>
            <input type="text" class="form-control" name="nombre_comercio" placeholder="Nombre con el que te ubicarán tus clientes" data-validation="required">
          </div>
          <div class="col-md-6">
            <label class="form-label">Teléfono</label>
            <input type="text" class="form-control" name="telefono" placeholder="Tu número de teléfono" data-validation="length" data-validation-length="min9" inputmode="numeric">
          </div>
          <div class="col-12">
            <label class="form-label">Breve descripción</label>
            <textarea class="form-control" name="descripcion" rows="3" placeholder="¿De qué trata tu comercio?" data-validation="required"></textarea>
          </div>
        </div>
      </div>

      <hr class="my-0">
      <h5 class="card-header">Redes Sociales</h5>
      <div class="card-body">
        <div class="row g-4">
          <div class="col-md-4">
            <label class="form-label">Facebook (link)</label>
            <input type="url" class="form-control" name="facebook" placeholder="https://facebook.com/tu-pagina" data-validation="url" data-validation-optional="true">
          </div>
          <div class="col-md-4">
            <label class="form-label">Instagram (link)</label>
            <input type="url" class="form-control" name="instagram" placeholder="https://instagram.com/tu-pagina" data-validation="url" data-validation-optional="true">
          </div>
          <div class="col-md-4">
            <label class="form-label">Youtube (link)</label>
            <input type="url" class="form-control" name="youtube" placeholder="https://youtube.com/tu-canal" data-validation="url" data-validation-optional="true">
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
              <option value="Perú">Perú</option>
              <option value="Argentina">Argentina</option>
              <option value="Bolivia">Bolivia</option>
              <option value="Chile">Chile</option>
              <option value="Colombia">Colombia</option>
              <option value="Ecuador">Ecuador</option>
              <option value="México">México</option>
              <option value="Paraguay">Paraguay</option>
              <option value="Uruguay">Uruguay</option>
              <option value="Venezuela">Venezuela</option>
              <option value="España">España</option>
              <option value="Estados Unidos">Estados Unidos</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Provincia</label>
            <input type="text" class="form-control" name="provincia" placeholder="Ej: Lima" data-validation="required">
          </div>
          <div class="col-md-4">
            <label class="form-label">Distrito</label>
            <input type="text" class="form-control" name="distrito" placeholder="Ej: Miraflores" data-validation="required">
          </div>
          <div class="col-12">
            <label class="form-label">Dirección o ubicación referencial</label>
            <textarea class="form-control" name="direccion" rows="2" placeholder="Ej: Av. Principal 123, cerca al parque central" data-validation="required"></textarea>
          </div>
        </div>
      </div>

      <hr class="my-0">
      <h5 class="card-header">Logo</h5>
      <div class="card-body">
        <div class="d-flex flex-column align-items-center gap-3 text-center">
          <div id="logo-preview" class="rounded border d-flex align-items-center justify-content-center" style="width:200px;height:200px;object-fit:contain;background:#f8f9fa;">
            <i class="icon-base bx bx-image-alt fs-1 text-body-secondary"></i>
          </div>
          <div>
            <label class="btn btn-outline-primary btn-sm">
              <i class="icon-base bx bx-upload me-1"></i> Subir imagen
              <input type="file" name="logo" accept="image/jpeg,image/png,image/jpg,image/webp"
                     class="d-none" id="logo-input" data-validation="required">
            </label>
            <br>
            <small class="text-body-secondary">PNG, JPG o WEBP. Máx 2MB</small>
          </div>
        </div>
      </div>

      <div class="card-body">
        <div class="pt-3 border-top">
          <button type="submit" class="btn btn-primary me-2" id="btnSubmit">
            <i class="icon-base bx bx-save me-1"></i> Guardar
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

    axios.post("{{ route('users.store') }}", formData)
      .then(function(response) {
        Swal.fire({
          title: '¡Creado!',
          text: response.data.message || 'Usuario creado correctamente.',
          icon: 'success',
          draggable: true
        });
        setTimeout(function() {
          location.href = response.data.redirect || "{{ route('users.index') }}";
        }, 1500);
      })
      .catch(function(error) {
        const msg = error.response?.data?.message || 'Error al guardar el usuario.';
        Swal.fire({ title: 'Error de validación', text: msg, icon: 'error', draggable: true });
      })
      .finally(function() {
        $('#btnSubmit').prop('disabled', false).html(originalHtml);
      });
  });
</script>
@endsection
