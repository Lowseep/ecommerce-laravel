@extends('layouts/landingLayout')

@section('title', $producto->nombre)

@section('content')
  <section class="py-5" style="background:#f5f5f9;">
    <div class="container-xxl">

      <div class="mb-4">
        <a href="{{ route('catalogo') }}" class="btn btn-outline-secondary">
          <i class="icon-base bx bx-arrow-back me-1"></i> Volver al catálogo
        </a>
      </div>

      <div class="row g-4">
        <div class="col-md-5">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center p-4">
              @if ($producto->imagen)
                <img src="{{ asset('storage/' . $producto->imagen) }}"
                     class="img-fluid rounded"
                     alt="{{ $producto->nombre }}"
                     style="max-height:350px;width:100%;object-fit:contain;">
              @else
                <div class="rounded border d-flex align-items-center justify-content-center mx-auto bg-light"
                     style="width:100%;height:300px;">
                  <i class="icon-base bx bx-image-alt fs-1 text-body-secondary"></i>
                </div>
              @endif
            </div>
          </div>
        </div>

        <div class="col-md-7">
          <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
              <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                  <h3 class="fw-bold mb-2">{{ $producto->nombre }}</h3>
                  @if ($producto->tipo_venta == 'estandar')
                    <span class="badge bg-success me-1">Estándar</span>
                  @else
                    <span class="badge bg-warning me-1">A tratar</span>
                  @endif
                  @if ($producto->categoria)
                    <span class="badge bg-label-info">{{ $producto->categoria->nombre }}</span>
                  @endif
                </div>
                @if ($producto->tipo_venta == 'estandar' && $producto->precio)
                  <h3 class="text-primary fw-bold mb-0">S/ {{ number_format($producto->precio, 2) }}</h3>
                @endif
              </div>

              <hr>

              <div class="mb-4">
                <h6 class="fw-semibold text-body-secondary mb-2">Descripción</h6>
                <p class="mb-0">{{ $producto->descripcion ?: 'Sin descripción' }}</p>
              </div>

              <hr>

              <h6 class="fw-semibold text-body-secondary mb-3">Datos del vendedor</h6>
              <div class="row g-3">
                <div class="col-sm-6">
                  <div class="d-flex align-items-center gap-2">
                    <i class="icon-base bx bx-store text-primary"></i>
                    <div>
                      <small class="text-body-secondary d-block">Comercio</small>
                      <span class="fw-medium">{{ $producto->user?->nombre_comercio ?? $producto->user?->nombres ?? '—' }}</span>
                    </div>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="d-flex align-items-center gap-2">
                    <i class="icon-base bx bx-phone text-primary"></i>
                    <div>
                      <small class="text-body-secondary d-block">Teléfono</small>
                      <span class="fw-medium">{{ $producto->user?->telefono ?? '—' }}</span>
                    </div>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="d-flex align-items-center gap-2">
                    <i class="icon-base bx bx-envelope text-primary"></i>
                    <div>
                      <small class="text-body-secondary d-block">Correo</small>
                      <span class="fw-medium">{{ $producto->user?->correo ?? '—' }}</span>
                    </div>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="d-flex align-items-center gap-2">
                    <i class="icon-base bx bx-map text-primary"></i>
                    <div>
                      <small class="text-body-secondary d-block">Ubicación</small>
                      <span class="fw-medium">{{ $producto->user?->distrito ?? '—' }}, {{ $producto->user?->provincia ?? '—' }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>
@endsection
