@extends('layouts/contentNavbarLayout')
@section('title', 'Productos')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-semibold mb-0">Detalle del producto</h4>
    <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary">
      <i class="icon-base bx bx-arrow-back me-1"></i> Volver
    </a>
  </div>

  <div class="row">
    <div class="col-md-4">
      <div class="card mb-4 h-100">
        <div class="card-body text-center">
          @if ($producto->imagen)
            <img src="{{ asset('storage/' . $producto->imagen) }}"
                 class="img-fluid rounded"
                 style="max-height:280px;width:100%;object-fit:contain;">
          @else
            <div class="rounded border d-flex align-items-center justify-content-center mx-auto"
                 style="width:100%;height:260px;background:#f8f9fa;">
              <i class="icon-base bx bx-image-alt fs-1 text-body-secondary"></i>
            </div>
          @endif
        </div>
      </div>
    </div>

    <div class="col-md-8">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
              <h4 class="fw-bold mb-1">{{ $producto->nombre }}</h4>
              @if ($producto->tipo_venta == 'estandar')
                <span class="badge bg-success me-1">Estándar</span>
              @else
                <span class="badge bg-warning me-1">A tratar</span>
              @endif
              <span class="badge bg-label-info">{{ $producto->categoria->nombre ?? 'Sin categoría' }}</span>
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

          <div class="row g-3">
            <div class="col-sm-6">
              <small class="text-body-secondary d-block">Emprendimiento</small>
              <span class="fw-medium">{{ $producto->user?->nombre_comercio ?? $producto->user?->nombres ?? '—' }}</span>
            </div>
            <div class="col-sm-6">
              <small class="text-body-secondary d-block">Correo</small>
              <span class="fw-medium">{{ $producto->user?->correo ?? '—' }}</span>
            </div>
            <div class="col-sm-6">
              <small class="text-body-secondary d-block">Teléfono</small>
              <span class="fw-medium">{{ $producto->user?->telefono ?? '—' }}</span>
            </div>
            <div class="col-sm-6">
              <small class="text-body-secondary d-block">Registrado</small>
              <span class="fw-medium">{{ $producto->created_at ? $producto->created_at->format('d/m/Y') : '—' }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
