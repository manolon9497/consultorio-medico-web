@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="col-md-5">
            <div class="card border-0 shadow-lg rounded-4 text-white" style="background: #1a2a3a; /* Azul oscuro médico */">
                <div class="card-header text-center p-4 border-0" style="background: transparent;">
                    <div class="mb-3">
                        <i class="bi bi-hospital-fill text-primary" style="font-size: 4rem;"></i>
                    </div>
                    <h3 class="fw-bold mb-0">Acceso al Consultorio</h3>
                    <p class="opacity-75">Sistema de Gestión Médica</p>
                </div>

                <div class="card-body p-5 pt-0">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="email" class="form-label fw-bold opacity-75">Correo Electrónico</label>
                            <div class="input-group">
                                <span class="input-group-text border-0 text-white" style="background: #2c3e50;"><i class="bi bi-envelope-fill"></i></span>
                                <input id="email" type="email" class="form-control border-0 text-white @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus style="background: #2c3e50; /* Input oscuro */" placeholder="nombre@hospital.com">
                            </div>
                            @error('email')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-bold opacity-75">Contraseña</label>
                            <div class="input-group">
                                <span class="input-group-text border-0 text-white" style="background: #2c3e50;"><i class="bi bi-shield-lock-fill"></i></span>
                                <input id="password" type="password" class="form-control border-0 text-white @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" style="background: #2c3e50;" placeholder="••••••••">
                            </div>
                            @error('password')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4 d-flex justify-content-between">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }} style="background-color: #2c3e50; border-color: #4a6278;">
                                <label class="form-check-label opacity-75" for="remember">
                                    Mantener sesión iniciada
                                </label>
                            </div>
                            @if (Route::has('password.request'))
                                <a class="text-decoration-none text-primary small fw-bold" href="{{ route('password.request') }}">
                                    ¿Olvidaste tu contraseña?
                                </a>
                            @endif
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg py-3 fw-bold rounded-pill shadow-sm">
                                <i class="bi bi-box-arrow-in-right me-2"></i> Ingresar al Sistema
                            </button>
                        </div>

                        <hr class="border-secondary opacity-25 my-4">

                        <div class="text-center opacity-75">
                            ¿Eres nuevo médico? 
                            <a href="{{ route('register') }}" class="text-primary fw-bold text-decoration-none ms-1">
                                Regístrate aquí
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body {
        background-color: #f0f2f5; /* Gris claro limpio para el fondo */
        background-image: url('https://img.freepik.com/free-photo/blur-hospital_1203-7957.jpg?w=1380&t=st=1704298000~exp=1704298600~hmac=4a8b72b36948594c735352002296192970336636856533943949908598333369'); /* Opcional: Fondo borroso de hospital */
        background-size: cover;
        background-position: center;
        background-blend-mode: overlay;
    }
</style>
@endsection