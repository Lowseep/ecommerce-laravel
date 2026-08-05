@extends('layouts/contentNavbarLayout')
@section('title', 'Categoría')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-semibold mb-0">Editar categoría</h4>
    <a href="{{ route('categorias.index') }}" class="btn btn-outline-secondary">
      <i class="icon-base bx bx-arrow-back me-1"></i> Volver
    </a>
  </div>

  <div class="card">
    <div class="card-body">
      <form id="formCategoria" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
          <label class="form-label">Nombre <span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="nombre" name="nombre" value="{{ old('nombre', $categoria->nombre) }}" data-validation="required custom length" data-validation-length="min2-max255" data-validation-regexp="^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$">
        </div>

        <div class="mb-0">
          <label class="form-label">Imagen</label>
          <div class="d-flex flex-column align-items-center gap-3 text-center">
            @if ($categoria->imagen)
              <img src="{{ asset('storage/' . $categoria->imagen) }}" id="imagen-preview" style="width:200px;height:200px;object-fit:contain;">
            @else
              <div id="imagen-preview" class="rounded border d-flex align-items-center justify-content-center" style="width:200px;height:200px;background:#f8f9fa;">
                <i class="icon-base bx bx-image-alt fs-1 text-body-secondary"></i>
              </div>
            @endif
            <div>
              <label class="btn btn-outline-primary btn-sm">
                <i class="icon-base bx bx-upload me-1"></i> Cambiar imagen
                <input type="file" name="imagen" accept="image/jpeg,image/png,image/jpg,image/webp"
                       class="d-none" id="imagen-input">
              </label>
              <br>
              <small class="text-body-secondary">PNG, JPG o WEBP. Máx 2MB</small>
            </div>
          </div>
        </div>

        <div class="mt-4 pt-3 border-top">
          <button type="submit" class="btn btn-primary me-2" id="btnSubmit">
            <i class="icon-base bx bx-save me-1"></i> Actualizar
          </button>
          <a href="{{ route('categorias.index') }}" class="btn btn-outline-secondary">
            <i class="icon-base bx bx-x me-1"></i> Cancelar
          </a>
        </div>
      </form>
    </div>
  </div>
@endsection

@section('scripts')
<script>
  document.getElementById('imagen-input').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(event) {
        const preview = document.getElementById('imagen-preview');
        preview.outerHTML = `<img src="${event.target.result}" id="imagen-preview" style="width:200px;height:200px;object-fit:contain;">`;
      };
      reader.readAsDataURL(file);
    }
  });

  $('#formCategoria').submit(function(e) {
    if (e.isDefaultPrevented()) return;
    e.preventDefault();

    const $btn = $('#btnSubmit').prop('disabled', true);
    const originalHtml = $btn.html();
    $btn.html('<span class="spinner-border spinner-border-sm me-1"></span> Guardando...');

    const formData = new FormData(this);
    formData.append('_method', 'PUT');

    axios.post("{{ route('categorias.update', $categoria->id) }}", formData)
      .then(function(response) {
        Swal.fire({
          title: '¡Actualizada!',
          text: response.data.message || 'Categoría actualizada correctamente.',
          icon: 'success',
          draggable: true
        });
        setTimeout(function() {
          location.href = response.data.redirect || "{{ route('categorias.index') }}";
        }, 1500);
      })
      .catch(function(error) {
        const msg = error.response?.data?.message || 'Error al actualizar la categoría.';
        Swal.fire({ title: 'Error', text: msg, icon: 'error', draggable: true });
      })
      .finally(function() {
        $('#btnSubmit').prop('disabled', false).html(originalHtml);
      });
  });
</script>
@endsection
