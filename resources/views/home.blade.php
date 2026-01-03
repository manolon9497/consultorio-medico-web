@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="fw-bold text-primary">
                <i class="bi bi-speedometer2 me-2"></i>Panel de Control
            </h2>
            <p class="text-muted">Bienvenido al sistema, Dr. {{ Auth::user()->name }}</p>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6 mb-4">
            <div class="card shadow border-0 h-100">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-people-fill text-primary" style="font-size: 3rem;"></i>
                    </div>
                    <h3 class="card-title">Pacientes</h3>
                    <a href="{{ route('patients.index') }}" class="btn btn-outline-primary mt-2">
                        Ver Listado
                    </a>
                    <a href="{{ route('patients.create') }}" class="btn btn-primary mt-2 ms-1">
                        Nuevo
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card shadow border-0 h-100">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-calendar-check-fill text-success" style="font-size: 3rem;"></i>
                    </div>
                    <h3 class="card-title">Agenda</h3>
                    <a href="{{ route('appointments.index') }}" class="btn btn-outline-success mt-2">
                        Ver Agenda
                    </a>
                    <a href="{{ route('appointments.create') }}" class="btn btn-success mt-2 ms-1">
                        Agendar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card shadow border-0 rounded-4">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="mb-0 fw-bold text-secondary">
                        <i class="bi bi-pie-chart-fill me-2 text-primary"></i>Estadísticas en Tiempo Real
                    </h5>
                </div>
                <div class="card-body">
                    <div style="height: 300px; width: 100%; display: flex; justify-content: center;">
                        <canvas id="medicalChart"></canvas>
                    </div>
                </div>
                <div class="card-footer bg-white text-center text-muted small border-0">
                    Datos obtenidos vía API REST (/api/stats)
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('medicalChart');
        if (!ctx) return; // Si no encuentra el canvas, no hace nada

        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                new Chart(ctx.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Médicos', 'Pacientes', 'Citas Pendientes', 'Citas Atendidas'],
                        datasets: [{
                            data: [
                                data.data.total_doctors,
                                data.data.total_patients,
                                data.data.pending_appointments,
                                (data.data.total_appointments - data.data.pending_appointments)
                            ],
                            backgroundColor: ['#0d6efd', '#198754', '#ffc107', '#6c757d'],
                            borderWidth: 0
                        }]
                    },
                    options: { responsive: true, maintainAspectRatio: false }
                });
            })
            .catch(err => console.error("Error API:", err));
    });
</script>
@endsection