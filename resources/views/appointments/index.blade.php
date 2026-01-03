@extends('layouts.app')

@section('content')
<div class="container">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0 text-dark">
                <i class="bi bi-calendar-week-fill me-2 text-success"></i>Agenda de Citas
            </h2>
            <p class="text-muted mb-0">
                @if(Auth::user()->role == 'admin')
                    Vista Global de Consultas
                @else
                    Mi Agenda Personal
                @endif
            </p>
        </div>
        <a href="{{ route('appointments.create') }}" class="btn btn-success shadow-sm rounded-pill px-4">
            <i class="bi bi-plus-lg me-1"></i> Agendar Cita
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow border-0 rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3">Fecha y Hora</th>
                        <th>Paciente</th>
                        <th>Motivo de Consulta</th>
                        
                        @if(Auth::user()->role == 'admin')
                            <th>Médico Asignado</th>
                        @endif

                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $cita)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark">
                                {{ \Carbon\Carbon::parse($cita->fecha_cita)->format('d/m/Y') }}
                            </div>
                            <small class="text-primary">
                                <i class="bi bi-clock me-1"></i>
                                {{ \Carbon\Carbon::parse($cita->fecha_cita)->format('h:i A') }}
                            </small>
                        </td>
                        <td>
                            <div class="fw-bold">{{ $cita->patient->nombre }} {{ $cita->patient->apellido }}</div>
                            <small class="text-muted">{{ $cita->patient->telefono }}</small>
                        </td>
                        <td>
                            <span class="text-secondary fst-italic">{{ $cita->motivo }}</span>
                        </td>

                        @if(Auth::user()->role == 'admin')
                            <td>
                                <span class="badge bg-light text-dark border">
                                    Dr. {{ $cita->doctor->name }}
                                </span>
                            </td>
                        @endif

                        <td>
                            @if($cita->estado == 'pendiente')
                                <span class="badge bg-warning text-dark rounded-pill px-3">
                                    <i class="bi bi-hourglass-split me-1"></i>Pendiente
                                </span>
                            @else
                                <span class="badge bg-success rounded-pill px-3">
                                    <i class="bi bi-check2 me-1"></i>Atendida
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-calendar-x display-1 d-block mb-3 opacity-25"></i>
                            No hay citas programadas en la agenda.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection