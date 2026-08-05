<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
  <div class="app-brand demo">
    <a href="{{ url('/') }}" class="app-brand-link">
      <span class="app-brand-logo demo">
        <img src="{{ asset('img/abeja.png') }}" alt="Logo" class="img-fluid" style="max-height: 32px; width: auto;">
      </span>
      <span class="app-brand-text demo menu-text fw-bold fs-5">{{ config('variables.templateName') }}</span>
    </a>
    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
      <i class="icon-base bx bx-chevron-left bx-sm d-flex align-items-center justify-content-center"></i>
    </a>
  </div>

  <div class="menu-inner-shadow"></div>

  <ul class="menu-inner py-1">
    @foreach ($menuData[0]->menu as $menu)
      @if (isset($menu->menuHeader))
        <li class="menu-header small text-uppercase">
          <span class="menu-header-text">{{ $menu->menuHeader }}</span>
        </li>
      @elseif (isset($menu->submenu))
        <li class="menu-item">
          <a href="javascript:void(0);" class="menu-link menu-toggle">
            @if (isset($menu->icon))
              <i class="{{ $menu->icon }}"></i>
            @endif
            <div>{{ $menu->name }}</div>
          </a>
          <ul class="menu-sub">
            @foreach ($menu->submenu as $sub)
              <li class="menu-item">
                <a href="{{ isset($sub->url) ? url($sub->url) : 'javascript:void(0);' }}" class="menu-link" {{ isset($sub->target) ? 'target=' . $sub->target : '' }}>
                  <div>{{ $sub->name }}</div>
                </a>
              </li>
            @endforeach
          </ul>
        </li>
      @else
        <li class="menu-item">
          <a href="{{ isset($menu->url) ? url($menu->url) : 'javascript:void(0);' }}" class="menu-link" {{ isset($menu->target) ? 'target=' . $menu->target : '' }}>
            @if (isset($menu->icon))
              <i class="{{ $menu->icon }}"></i>
            @endif
            <div>{{ $menu->name }}</div>
            @if (isset($menu->badge))
              <span class="badge rounded-pill {{ $menu->badge[0] }} ms-auto">{{ $menu->badge[1] }}</span>
            @endif
          </a>
        </li>
      @endif
    @endforeach
  </ul>
</aside>
