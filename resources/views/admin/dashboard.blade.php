@extends('layouts/contentNavbarLayout')
@section('title', 'Dashboard')

@section('content')
  <h4 class="mb-4 fw-semibold">Dashboard</h4>

  <div class="row g-4">
    <div class="col-xl-4 col-lg-6 col-md-6">
      <div class="card h-100">
        <div class="card-body text-center">
          <div class="avatar avatar-lg mb-3">
            <span class="avatar-initial rounded-3 bg-label-primary">
              <i class="icon-base bx bx-group fs-2"></i>
            </span>
          </div>
          <h5 class="card-title mb-0">{{ $emprendimientos }}</h5>
          <small class="text-body-secondary">Negocios</small>
        </div>
      </div>
    </div>

    <div class="col-xl-4 col-lg-6 col-md-6">
      <div class="card h-100">
        <div class="card-body text-center">
          <div class="avatar avatar-lg mb-3">
            <span class="avatar-initial rounded-3 bg-label-warning">
              <i class="icon-base bx bx-category fs-2"></i>
            </span>
          </div>
          <h5 class="card-title mb-0">{{ $categorias }}</h5>
          <small class="text-body-secondary">Categorías</small>
        </div>
      </div>
    </div>

    <div class="col-xl-4 col-lg-6 col-md-6">
      <div class="card h-100">
        <div class="card-body text-center">
          <div class="avatar avatar-lg mb-3">
            <span class="avatar-initial rounded-3 bg-label-success">
              <i class="icon-base bx bx-package fs-2"></i>
            </span>
          </div>
          <h5 class="card-title mb-0">{{ $productos }}</h5>
          <small class="text-body-secondary">Productos</small>
        </div>
      </div>
    </div>
  </div>
@endsection
