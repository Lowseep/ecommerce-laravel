@extends('layouts/blankLayout')

@section('title', 'Iniciar Sesión')

@section('page-style')
  @vite(['resources/assets/vendor/scss/pages/page-auth.scss'])
@endsection

@section('content')
  <div class="container-xxl">
    <div class="authentication-wrapper authentication-basic container-p-y">
      <div class="authentication-inner">
        <div class="card px-sm-6 px-0">
          <div class="card-body">
            <div class="app-brand justify-content-center">
              <a href="{{ url('/') }}" class="app-brand-link gap-2">
                <span class="app-brand-logo demo">
                  <img src="{{ asset('img/abeja.png') }}" alt="Logo" class="img-fluid" style="max-height:32px;width:auto;">
                </span>
                <span class="app-brand-text demo text-heading fw-bold">{{ config('variables.templateName') }}</span>
              </a>
            </div>
            <h4 class="mb-1">¡Bienvenido a {{ config('variables.templateName') }}!</h4>
            <p class="mb-6">Inicia sesión en tu cuenta y comienza la aventura.</p>

            <form id="loginForm" autocomplete="off" novalidate>
              <div class="mb-6">
                <label for="email" class="form-label">Correo o Usuario <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="email" name="email" placeholder="Ingresa tu correo o usuario" autofocus
                  data-validation="required length"
                  data-validation-length="min3"
                  data-validation-error-msg-required="El correo o usuario es obligatorio."
                  data-validation-error-msg-length="El correo o usuario debe tener al menos 3 caracteres.">
              </div>
              <div class="mb-6 form-password-toggle">
                <label class="form-label" for="password">Contraseña <span class="text-danger">*</span></label>
                <div class="password-toggle-wrapper">
                  <input type="password" id="password" class="form-control" name="password"
                    placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                    data-validation="required length"
                    data-validation-length="min6"
                    data-validation-error-msg-required="La contraseña es obligatoria."
                    data-validation-error-msg-length="La contraseña debe tener al menos 6 caracteres.">
                  <span class="input-group-text cursor-pointer"><i class="icon-base bx bx-hide"></i></span>
                </div>
              </div>
              <div class="mb-8">
                <div class="form-check mb-0">
                  <input class="form-check-input" type="checkbox" id="remember-me">
                  <label class="form-check-label" for="remember-me">Recordarme</label>
                </div>
              </div>
              <div class="mb-6">
                <button class="btn btn-primary d-grid w-100" type="submit" id="btnLogin">
                  Iniciar sesión
                </button>
              </div>
            </form>

            <p class="text-center">
              <span>¿Nuevo en la plataforma?</span>
              <a href="{{ route('register') }}">
                <span>Crear una cuenta</span>
              </a>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('scripts')
  <script>
    $('#loginForm').submit(function(e) {
      e.preventDefault();

      if (!$(this).isValid()) return;

      axios.post("{{ route('login.submit') }}", {
        email: $('#email').val(),
        password: $('#password').val()
      })
        .then(function(response) {
          location.href = response.data.redirect;
        })
        .catch(function(error) {
          Swal.fire({
            title: 'Error',
            text: error.response.data.message,
            icon: 'error',
            confirmButtonText: 'Aceptar'
          });
        });
    });
  </script>
@endsection
