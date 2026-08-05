@extends('layouts/blankLayout')

@section('title', 'Registro')

@section('page-style')
@vite(['resources/assets/vendor/scss/pages/page-auth.scss'])
@endsection

@section('content')
<div class="container-xxl">
    <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner">
            <div class="card px-sm-6 px-0">
                <div class="card-body">
                    <div class="app-brand justify-content-center mb-6">
                        <a href="{{ url('/') }}" class="app-brand-link gap-2">
                            <span class="app-brand-logo demo">
                              <img src="{{ asset('img/abeja.png') }}" alt="Logo" class="img-fluid" style="max-height:32px;width:auto;">
                            </span>
                            <span class="app-brand-text demo text-heading fw-bold">{{ config('variables.templateName') }}</span>
                        </a>
                    </div>
                    <h4 class="mb-1">Comienza tu aventura 🚀</h4>
                    <p class="mb-6">Crea tu cuenta y empieza a gestionar.</p>

                    <form id="registerForm">
                        @csrf

                        <h5 class="fw-semibold mb-3">Datos de comercio</h5>

                        <div class="mb-6">
                            <label for="nombre_comercio" class="form-label">Nombre de comercio <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nombre_comercio" name="nombre_comercio" placeholder="Nombre de tu tienda"
                                data-validation="required length"
                                data-validation-length="min3"
                                data-validation-error-msg-required="El nombre del comercio es obligatorio."
                                data-validation-error-msg-length="El nombre del comercio debe tener al menos 3 caracteres.">
                        </div>
                        <div class="mb-6">
                            <label for="descripcion" class="form-label">Breve Descripción de comercio <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="descripcion" name="descripcion" placeholder="Describe brevemente tu negocio" rows="3"
                                data-validation="required length"
                                data-validation-length="min10"
                                data-validation-error-msg-required="La descripción del comercio es obligatoria."
                                data-validation-error-msg-length="La descripción debe tener al menos 10 caracteres."></textarea>
                        </div>

                        <hr class="my-6">

                        <h5 class="fw-semibold mb-3">Datos personales</h5>

                        <div class="mb-6">
                            <label for="nombres" class="form-label">Nombres y Apellidos <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nombres" name="nombres" placeholder="Ingresa tus nombres y apellidos" autofocus
                                data-validation="required length"
                                data-validation-length="min3"
                                data-validation-error-msg-required="Los nombres y apellidos son obligatorios."
                                data-validation-error-msg-length="Los nombres deben tener al menos 3 caracteres.">
                        </div>
                        <div class="mb-6">
                            <label for="telefono" class="form-label">Teléfono <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="telefono" name="telefono" placeholder="Tu número de teléfono" inputmode="numeric"
                                data-validation="length"
                                data-validation-length="min9"
                                data-validation-error-msg-required="El teléfono es obligatorio."
                                data-validation-error-msg-length="El teléfono debe tener al menos 9 digitos.">
                        </div>
                        <div class="mb-6">
                            <label for="correo" class="form-label">Correo Electrónico <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="correo" name="correo" placeholder="correo@ejemplo.com"
                                data-validation="required email"
                                data-validation-error-msg-required="El correo electrónico es obligatorio."
                                data-validation-error-msg-email="Ingresa un correo electrónico válido.">
                        </div>
                        <div class="mb-6 form-password-toggle">
                            <label for="password" class="form-label">Contraseña <span class="text-danger">*</span></label>
                            <div class="password-toggle-wrapper">
                            <input type="password" id="password" class="form-control" name="password" placeholder="············"
                                data-validation="required length confirmation"
                                data-validation-length="min6"
                                data-validation-error-msg-required="La contraseña es obligatoria."
                                data-validation-error-msg-length="La contraseña debe tener al menos 6 caracteres."
                                data-validation-error-msg-confirmation="Las contraseñas no coinciden.">
                            <span class="input-group-text cursor-pointer"><i class="icon-base bx bx-hide"></i></span>
                            </div>
                        </div>
                        <div class="mb-6 form-password-toggle">
                            <label for="password_confirmation" class="form-label">Confirmar contraseña <span class="text-danger">*</span></label>
                            <div class="password-toggle-wrapper">
                            <input type="password" id="password_confirmation" class="form-control" name="password_confirmation"
                                data-validation="required"
                                data-validation-error-msg-required="Confirma tu contraseña.">
                            <span class="input-group-text cursor-pointer"><i class="icon-base bx bx-hide"></i></span>
                            </div>
                        </div>

                        <button class="btn btn-primary d-grid w-100" type="submit" id="btnRegister">
                            Registrarse
                        </button>
                    </form>

                    <p class="text-center mt-6">
                        <span>¿Ya tienes una cuenta?</span>
                        <a href="{{ url('/login') }}">
                            <span>Inicia sesión</span>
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
    $('#registerForm').submit(function(e) {
        e.preventDefault();

        if (!$(this).isValid()) return;

        $('#btnRegister').prop('disabled', true);

        axios.post("{{ route('register.submit') }}", {
            nombres: $('#nombres').val(),
            correo: $('#correo').val(),
            nombre_comercio: $('#nombre_comercio').val(),
            descripcion: $('#descripcion').val(),
            telefono: $('#telefono').val(),
            password: $('#password').val(),
            password_confirmation: $('#password_confirmation').val(),
        })
        .then(function(response) {
            location.href = response.data.redirect;
        })
        .catch(function(error) {
            $('#btnRegister').prop('disabled', false);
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
