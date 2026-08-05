@extends('layouts/contentNavbarLayout')
@section('title', 'Mis Productos')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-semibold mb-0">Editar producto</h4>
    <a href="{{ route('vendedor.productos.index') }}" class="btn btn-outline-secondary">
      <i class="icon-base bx bx-arrow-back me-1"></i> Volver
    </a>
  </div>

  <div class="card">
    <div class="card-body">
      <form id="formProducto" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')

        <div class="mb-3">
          <label class="form-label">Nombre del producto o servicio <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="nombre" value="{{ $producto->nombre }}" placeholder="Ej: Tortas Personalizadas"
            data-validation="required length"
            data-validation-length="min3"
            data-validation-error-msg-required="El nombre es obligatorio."
            data-validation-error-msg-length="Mínimo 3 caracteres.">
        </div>

        <div class="mb-3">
          <label class="form-label">Descripción <span class="text-danger">*</span></label>
          <textarea class="form-control" name="descripcion" rows="3" placeholder="Descripción del producto o servicio"
            data-validation="required length"
            data-validation-length="min10"
            data-validation-error-msg-required="La descripción es obligatoria."
            data-validation-error-msg-length="Mínimo 10 caracteres.">{{ $producto->descripcion }}</textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Categoría <span class="text-danger">*</span></label>
          <select class="form-control" name="categoria_id" data-validation="required"
            data-validation-error-msg-required="Seleccione una categoría.">
            <option value="">Seleccionar categoría...</option>
            @foreach ($categorias as $cat)
              <option value="{{ $cat->id }}" {{ $producto->categoria_id == $cat->id ? 'selected' : '' }}>{{ $cat->nombre }}</option>
            @endforeach
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Tipo de venta <span class="text-danger">*</span></label>
          <div class="d-flex gap-4 mt-1">
            <div class="form-check">
              <input class="form-check-input" type="radio" name="tipo_venta" id="tipoEstandar" value="estandar" {{ $producto->tipo_venta == 'estandar' ? 'checked' : '' }} data-validation="required"
                data-validation-error-msg-required="Seleccione un tipo de venta.">
              <label class="form-check-label" for="tipoEstandar">Precio exacto</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="tipo_venta" id="tipoATratar" value="a_tratar" {{ $producto->tipo_venta == 'a_tratar' ? 'checked' : '' }}
                data-validation-error-msg-required="Seleccione un tipo de venta.">
              <label class="form-check-label" for="tipoATratar">A tratar</label>
            </div>
          </div>
        </div>

        <div class="mb-3" id="precioField" @if($producto->tipo_venta == 'a_tratar') style="display:none;" @endif>
          <label class="form-label">Precio</label>
          <div class="input-group">
            <span class="input-group-text">S/</span>
            <input type="number" class="form-control" name="precio" value="{{ $producto->precio }}" placeholder="0.00" step="0.01" min="0"
              data-validation="required"
              data-validation-error-msg-required="Ingrese un precio para este producto.">
          </div>
        </div>

        <div class="mb-0">
          <label class="form-label">Imagen principal</label>
          <div class="d-flex flex-column align-items-center gap-3 text-center">
            <div class="position-relative d-inline-block">
              @if ($producto->imagen)
                <img src="{{ asset('storage/' . $producto->imagen) }}" id="imagen-preview" style="width:200px;height:200px;object-fit:contain;">
              @else
                <div id="imagen-preview" class="rounded border d-flex align-items-center justify-content-center" style="width:200px;height:200px;object-fit:contain;background:#f8f9fa;">
                  <i class="icon-base bx bx-image-alt fs-1 text-body-secondary"></i>
                </div>
              @endif
              <button type="button" id="btn-clear-imagen" class="btn btn-sm btn-danger rounded-circle position-absolute top-0 end-0 d-none" style="transform:translate(30%,-30%);padding:2px 6px;line-height:1;">
                <i class="icon-base bx bx-x"></i>
              </button>
            </div>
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
            <i class="icon-base bx bx-save me-1"></i> Guardar cambios
          </button>
          <a href="{{ route('vendedor.productos.index') }}" class="btn btn-outline-secondary">
            <i class="icon-base bx bx-x me-1"></i> Cancelar
          </a>
        </div>
      </form>
    </div>
  </div>
@endsection

@section('scripts')
<script>
  const input = document.getElementById('imagen-input');
  const clearBtn = document.getElementById('btn-clear-imagen');

  @if ($producto->imagen)
    clearBtn.classList.remove('d-none');
  @endif

  input.addEventListener('change', function() {
    if (this.files && this.files[0]) {
      const reader = new FileReader();
      reader.onload = function(e) {
        const el = document.getElementById('imagen-preview');
        if (el && el.tagName === 'IMG') {
          el.src = e.target.result;
        } else if (el) {
          el.outerHTML = `<img src="${e.target.result}" id="imagen-preview" style="width:200px;height:200px;object-fit:contain;">`;
        }
      };
      reader.readAsDataURL(this.files[0]);
      clearBtn.classList.remove('d-none');
    }
  });

  clearBtn.addEventListener('click', function() {
    input.value = '';
    const el = document.getElementById('imagen-preview');
    if (el && el.tagName === 'IMG') {
      el.outerHTML = `<div id="imagen-preview" class="rounded border d-flex align-items-center justify-content-center" style="width:200px;height:200px;object-fit:contain;background:#f8f9fa;"><i class="icon-base bx bx-image-alt fs-1 text-body-secondary"></i></div>`;
    }
    clearBtn.classList.add('d-none');
  });

  $('input[name="tipo_venta"]').on('change', function() {
    const $precio = $('input[name="precio"]');
    if ($(this).val() === 'a_tratar') {
      $('#precioField').hide();
      $precio.removeAttr('data-validation');
    } else {
      $('#precioField').show();
      $precio.attr('data-validation', 'required');
    }
  });

  $('#formProducto').submit(function(e) {
    if (e.isDefaultPrevented()) return;
    e.preventDefault();
    if (!$(this).isValid()) return;

    const $btn = $('#btnSubmit').prop('disabled', true);
    const originalHtml = $btn.html();
    $btn.html('<span class="spinner-border spinner-border-sm me-1"></span> Guardando...');

    const formData = new FormData(this);
    formData.append('_method', 'PUT');

    axios.post("{{ route('vendedor.productos.update', $producto->id) }}", formData)
      .then(function(response) {
        Swal.fire({ title: '¡Actualizado!', text: response.data.message, icon: 'success', draggable: true });
        setTimeout(() => location.href = response.data.redirect || "{{ route('vendedor.productos.index') }}", 1500);
      })
      .catch(function(error) {
        const msg = error.response?.data?.message || 'Error al actualizar.';
        Swal.fire({ title: 'Error', text: msg, icon: 'error', draggable: true });
      })
      .finally(function() {
        $('#btnSubmit').prop('disabled', false).html(originalHtml);
      });
  });
</script>
@endsection
