<footer class="landing-footer pt-5 pb-4">
  <div class="container-xxl">
    <div class="row g-4 align-items-start">
      <div class="col-lg-5">
        <div class="d-flex align-items-center gap-2 mb-3">
          <img src="{{ asset('img/abeja.png') }}" alt="" style="height:32px;width:auto;">
          <span class="fw-bold fs-5" style="color:#22303e;">{{ config('variables.templateName') }}</span>
        </div>
        <p class="small mb-3" style="color:#8592a3;line-height:1.7;">
          Somos una colmena de emprendimientos y negocios locales.<br>
          Tienes las herramientas para posicionar tu negocio<br>
          y potenciar tus ventas. Compra local, compra en tu barrio.
        </p>
        <p class="small fw-semibold mb-0" style="color:#696cff;">#Encuéntralope</p>
      </div>
      <div class="col-lg-3">
        <h6 class="fw-bold mb-3" style="color:#22303e;">Explorar</h6>
        <ul class="list-unstyled mb-0">
          <li class="mb-2"><a href="{{ url('/') }}" class="text-decoration-none small" style="color:#8592a3;">Inicio</a></li>
          <li class="mb-2"><a href="{{ route('catalogo') }}" class="text-decoration-none small" style="color:#8592a3;">Catálogo</a></li>
          <li class="mb-2"><a href="{{ route('login') }}" class="text-decoration-none small" style="color:#8592a3;">Iniciar sesión</a></li>
          <li class="mb-0"><a href="{{ route('register') }}" class="text-decoration-none small" style="color:#8592a3;">Registrarse</a></li>
        </ul>
      </div>
      <div class="col-lg-4">
        <h6 class="fw-bold mb-3" style="color:#22303e;">Contacto</h6>
        <ul class="list-unstyled mb-0">
          <li class="mb-2" style="color:#8592a3;"><i class="icon-base bx bx-envelope me-2"></i> correo@encuentralo.pe</li>
          <li class="mb-0" style="color:#8592a3;"><i class="icon-base bx bx-phone me-2"></i> +51 999 999 999</li>
        </ul>
      </div>
    </div>
    <hr style="border-color:rgba(0,0,0,.08);">
    <div class="text-center">
      <small style="color:#8592a3;">&copy; {{ date('Y') }} {{ config('variables.templateName') }}. Todos los derechos reservados.</small>
    </div>
  </div>
</footer>
