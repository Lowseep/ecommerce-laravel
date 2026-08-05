@extends('layouts/landingLayout')

@section('title', 'Inicio')

@section('content')
  {{-- HERO SLIDER --}}
  <section class="landing-hero">
    <div class="landing-slider uk-visible-toggle" tabindex="-1"
         uk-slideshow="animation: slide; autoplay: true; autoplay-interval: 6000; pause-on-hover: true; ratio: false">
      <ul class="uk-slideshow-items">

        {{-- Slide 1: Bienvenida — overlay morado --}}
        <li>
          <div class="uk-position-cover slide-overlay-morado" style="background-image: url('{{ asset('img/fondo-slider-1.png') }}');">
            <div class="uk-position-center-left uk-position-medium">
              <div class="landing-slide-content-left text-white" style="padding-top:80px;">
                <div class="d-flex flex-column gap-3">
                  <a href="{{ route('register') }}" class="btn btn-light btn-lg px-4">Quiero Vender</a>
                  <a href="{{ route('catalogo') }}" class="btn btn-outline-light btn-lg px-4">Quiero Comprar</a>
                </div>
              </div>
            </div>
          </div>
        </li>

        {{-- Slide 2: Catálogo — overlay azul oscuro --}}
        <li>
          <div class="uk-position-cover slide-overlay-azul" style="background-image: url('{{ asset('img/fondo-slider-2.png') }}');">
            <div class="uk-position-center-left uk-position-medium">
              <div class="landing-slide-content-left text-white" style="padding-top:80px;">
                <div class="d-flex flex-column gap-3">
                  <a href="{{ route('catalogo') }}" class="btn btn-light btn-lg px-4">Ver Catálogo</a>
                  <span class="btn btn-outline-light btn-lg px-4" style="visibility:hidden;">Hidden</span>
                </div>
              </div>
            </div>
          </div>
        </li>

        {{-- Slide 3: Emprendimiento — overlay verde --}}
        <li>
          <div class="uk-position-cover slide-overlay-verde" style="background-image: url('{{ asset('img/fondo-slider-3.png') }}');">
            <div class="uk-position-center-left uk-position-medium">
              <div class="landing-slide-content-left text-white">
              </div>
            </div>
          </div>
        </li>

      </ul>

      {{-- Flechas --}}
      <a class="uk-position-center-left uk-position-small" href="#" uk-slidenav-previous uk-slideshow-item="previous"></a>
      <a class="uk-position-center-right uk-position-small" href="#" uk-slidenav-next uk-slideshow-item="next"></a>

      {{-- Dots --}}
      <ul class="uk-dotnav">
        <li uk-slideshow-item="0"><a href="#"></a></li>
        <li uk-slideshow-item="1"><a href="#"></a></li>
        <li uk-slideshow-item="2"><a href="#"></a></li>
      </ul>
    </div>
  </section>

  {{-- Categorías --}}
  <section class="py-5">
    <div class="container-xxl">
      <h2 class="text-center mb-2 fw-semibold">Nuestras Categorías</h2>
      <p class="text-center text-body-secondary mb-5">Explora nuestra variedad de productos organizados por categoría para encontrar lo que necesitas.</p>

      <div class="cat-slider uk-position-relative uk-visible-toggle" tabindex="-1" uk-slider="autoplay: true; autoplay-interval: 3000; pause-on-hover: true; finite: false">

        <ul class="uk-slider-items uk-child-width-1-3@s">
          @foreach ($categorias as $cat)
            <li>
              <a href="{{ route('catalogo') }}?categoria_id={{ $cat->id }}" class="text-decoration-none">
                <div class="uk-transition-toggle" tabindex="0">
                  <div class="uk-inline-clip uk-transition-scale-up uk-transition-opaque rounded-3 overflow-hidden shadow-sm">
                    @if ($cat->imagen)
                      <img src="{{ asset('storage/' . $cat->imagen) }}" alt="{{ $cat->nombre }}" class="w-100" style="height:250px;object-fit:cover;">
                    @else
                      <div class="d-flex align-items-center justify-content-center bg-primary bg-opacity-10" style="height:250px;">
                        <i class="icon-base bx bx-category fs-1 text-primary"></i>
                      </div>
                    @endif
                    <div class="uk-position-center">
                      <span class="btn btn-primary btn-sm px-3 py-2 fw-semibold">{{ $cat->nombre }}</span>
                    </div>
                  </div>
                </div>
              </a>
            </li>
          @endforeach
        </ul>

        <a class="uk-position-center-left uk-position-small" href="#" uk-slidenav-previous uk-slider-item="previous"></a>
        <a class="uk-position-center-right uk-position-small" href="#" uk-slidenav-next uk-slider-item="next"></a>

      </div>
    </div>
  </section>

  {{-- Banner Emprendedores --}}
  <section class="landing-banner">
    <div class="uk-position-cover" style="background-image: url('{{ asset('img/banner.png') }}');"></div>
  </section>
@endsection
