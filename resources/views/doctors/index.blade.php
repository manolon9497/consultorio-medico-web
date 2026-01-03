@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0 text-dark">
                <i class="bi bi-hospital-fill me-2 text-primary"></i>Personal Médico
            </h2>
            <p class="text-muted mb-0">Directorio de usuarios registrados en el sistema</p>
        </div>
        <div class="badge bg-primary fs-6 shadow-sm">
            Total: {{ $doctors->count() }} Usuarios
        </div>
    </div>

    <div class="row">
        @foreach($doctors as $doctor)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow border-0 rounded-4">
                <div class="card-body text-center p-4">
                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                        <span class="fs-2 fw-bold text-primary">{{ substr($doctor->name, 0, 1) }}</span>
                    </div>

                    <h5 class="card-title fw-bold mb-1">{{ $doctor->name }}</h5>
                    
                    @if($doctor->role == 'admin')
                        <span class="badge bg-dark mb-3">Administrador</span>
                    @else
                        <span class="badge bg-info text-dark mb-3">Médico General</span>
                    @endif

                    <div class="text-start mt-3">
                        <p class="mb-1 text-muted small"><i class="bi bi-envelope me-2"></i>Email:</p>
                        <p class="fw-bold text-dark text-break">{{ $doctor->email }}</p>

                        <p class="mb-1 text-muted small"><i class="bi bi-card-heading me-2"></i>Cédula:</p>
                        <p class="fw-bold text-dark">{{ $doctor->cedula ?? 'No registrada' }}</p>

                        <p class="mb-1 text-muted small"><i class="bi bi-mortarboard me-2"></i>Escuela:</p>
                        <p class="fw-bold text-dark">{{ $doctor->escuela ?? 'No registrada' }}</p>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 pb-4">
                    <small class="text-muted">Miembro desde: {{ $doctor->created_at->format('d/m/Y') }}</small>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection