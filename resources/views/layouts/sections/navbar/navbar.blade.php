<nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
  <div class="navbar-nav-left d-flex align-items-center">
    <a href="javascript:void(0);" class="layout-menu-toggle nav-link nav-icon-large ms-xl-auto me-0 me-xl-4">
      <i class="icon-base bx bx-menu bx-sm d-flex align-items-center justify-content-center"></i>
    </a>
  </div>

  <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
    <ul class="navbar-nav flex-row align-items-center ms-auto">
      <li class="nav-item navbar-dropdown dropdown-user dropdown">
        <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
          <div class="avatar avatar-online">
            <span class="avatar-initial rounded-circle bg-label-primary">{{ substr(Auth::user()->nombres, 0, 1) }}</span>
          </div>
        </a>
        <ul class="dropdown-menu dropdown-menu-end" style="margin-top: 0.25rem !important;">
          <li>
            <a class="dropdown-item" href="javascript:void(0);">
              <div class="d-flex">
                <div class="flex-shrink-0 me-3">
                  <div class="avatar avatar-online">
                    <span class="avatar-initial rounded-circle bg-label-primary">{{ substr(Auth::user()->nombres, 0, 1) }}</span>
                  </div>
                </div>
                <div class="flex-grow-1">
                  <h6 class="mb-0">{{ Auth::user()->nombres }}</h6>
                  <small class="text-body-secondary">{{ Auth::user()->correo }}</small>
                  @if (Auth::user()->perfil)
                    @php
                      $color = Auth::user()->perfil_id == 1 ? 'bg-label-primary' : 'bg-label-success';
                    @endphp
                    <span class="badge {{ $color }} mt-1">{{ Auth::user()->perfil->nombre }}</span>
                  @endif
                </div>
              </div>
            </a>
          </li>
          <li>
            <div class="dropdown-divider"></div>
          </li>
          <li>
            <a class="dropdown-item" href="{{ route('login') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
              <i class="icon-base bx bx-power-off me-3"></i>
              <span>Cerrar Sesión</span>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
              @csrf
            </form>
          </li>
        </ul>
      </li>
    </ul>
  </div>
</nav>
