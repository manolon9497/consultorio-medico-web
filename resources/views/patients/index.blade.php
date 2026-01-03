@extends('layouts.app')

@section('content')
<div class="container">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0 text-dark">
                <i class="bi bi-people-fill me-2 text-primary"></i>Pacientes
            </h2>
            <p class="text-muted mb-0">
                @if(Auth::user()->role == 'admin')
                    Vista de Administrador Global
                @else
                    Mis Pacientes Asignados
                @endif
            </p>
        </div>
        <a href="{{ route('patients.create') }}" class="btn btn-primary shadow-sm rounded-pill px-4">
            <i class="bi bi-plus-lg me-1"></i> Nuevo Expediente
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
                        <th class="ps-4 py-3">Paciente</th>
                        <th>Contacto</th>
                        <th>Historial / Alergias</th>
                        
                        @if(Auth::user()->role == 'admin')
                            <th><i class="bi bi-person-badge me-1"></i>Médico Tratante</th>
                        @endif

                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($patients as $patient)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark">{{ $patient->nombre }} {{ $patient->apellido }}</div>
                            <small class="text-muted">ID: #{{ $patient->id }}</small>
                        </td>
                        <td>
                            <i class="bi bi-telephone text-muted me-1"></i> {{ $patient->telefono }}
                        </td>
                        <td>
                            @if($patient->alergias)
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger mb-1">
                                    Alergias: {{ Str::limit($patient->alergias, 15) }}
                                </span><br>
                            @endif
                            @if($patient->historial_clinico)
                                <small class="text-muted fst-italic">
                                    {{ Str::limit($patient->historial_clinico, 30) }}...
                                </small>
                            @else
                                <small class="text-muted">Sin historial registrado.</small>
                            @endif
                        </td>

                        @if(Auth::user()->role == 'admin')
                            <td>
                                <span class="badge bg-info text-dark">
                                    Dr. {{ $patient->user->name ?? 'Desconocido' }}
                                </span>
                            </td>
                        @endif

                        <td class="text-end pe-4">
                            <form action="{{ route('patients.destroy', $patient->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-light text-danger btn-sm border" onclick="return confirm('¿Borrar expediente permanentemente?')" title="Eliminar">
                                    <i class="bi bi-trash3-fill"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-folder2-open display-1 d-block mb-3 opacity-25"></i>
                            No hay pacientes en la base de datos.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection