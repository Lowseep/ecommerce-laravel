<nav class="navbar navbar-expand-lg bg-white shadow-sm py-2">
  <div class="container-xxl d-flex align-items-center justify-content-between">
    <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
      <img src="{{ asset('img/abeja.png') }}" alt="Logo" style="height:32px;width:auto;">
      <span class="fw-bold fs-5">{{ config('variables.templateName') }}</span>
    </a>

    <div class="d-flex align-items-center gap-2">
      {{-- Carrito --}}
        <a href="{{ route('carrito.index') }}" class="btn btn-outline-primary btn-sm position-relative btn-carrito-nav">
          <i class="icon-base bx bx-cart"></i>
          @php
            if (auth()->check()) {
              $carritoCount = \App\Models\Carrito::where('user_id', auth()->id())->sum('cantidad');
            } else {
              $carritoCount = collect(session('carrito', []))->sum('cantidad');
            }
          @endphp
          <span id="carrito-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary" style="font-size:0.6rem;{{ $carritoCount > 0 ? '' : 'display:none;' }}">
            {{ $carritoCount }}
          </span>
        </a>
      {{-- Botones de sesión --}}
      @guest
        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Iniciar sesión</a>
        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Registrarse</a>
      @else
        <a href="javascript:void(0);" class="btn btn-outline-danger btn-sm" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
          <i class="icon-base bx bx-power-off me-1"></i> Cerrar Sesión
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
          @csrf
        </form>
      @endguest
    </div>
  </div>
</nav>
