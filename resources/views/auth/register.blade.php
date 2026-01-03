@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg rounded-4 text-white" style="background: #1a2a3a;">
                <div class="card-header text-center p-4 border-0" style="background: transparent;">
                    <div class="mb-3">
                        <i class="bi bi-person-badge-fill text-primary" style="font-size: 3.5rem;"></i>
                    </div>
                    <h3 class="fw-bold mb-0">Alta de Personal Médico</h3>
                    <p class="opacity-75">Únete al equipo de especialistas</p>
                </div>

                <div class="card-body p-5 pt-0">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold opacity-75">Nombre Completo</label>
                            <input type="text" class="form-control border-0 text-white @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required style="background: #2c3e50;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold opacity-75">Correo Institucional</label>
                            <input type="email" class="form-control border-0 text-white @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required style="background: #2c3e50;">
                            @error('email')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold opacity-75">Cédula Profesional</label>
                                <input type="text" class="form-control border-0 text-white" name="cedula" required style="background: #2c3e50;">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold opacity-75">Universidad / Escuela</label>
                                <input type="text" class="form-control border-0 text-white" name="escuela" required style="background: #2c3e50;">
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold opacity-75">Contraseña</label>
                                <input type="password" class="form-control border-0 text-white @error('password') is-invalid @enderror" name="password" required style="background: #2c3e50;">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold opacity-75">Confirmar Contraseña</label>
                                <input type="password" class="form-control border-0 text-white" name="password_confirmation" required style="background: #2c3e50;">
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill shadow fw-bold">
                                <i class="bi bi-file-earmark-check me-2"></i> Registrarse
                            </button>
                            <a href="{{ route('login') }}" class="btn btn-link text-decoration-none text-white opacity-75">
                                ¿Ya tienes cuenta? Inicia sesión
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
        background-color: #f0f2f5;
        background-image: url('https://img.freepik.com/free-photo/blur-hospital_1203-7957.jpg?w=1380');
        background-size: cover;
        background-position: center;
        background-blend-mode: overlay;
    }
</style>
@endsection