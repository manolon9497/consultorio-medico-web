@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white p-4 rounded-top-4">
                    <h3 class="mb-0"><i class="bi bi-person-lines-fill me-2"></i>Nuevo Expediente Clínico</h3>
                    <p class="mb-0 opacity-75">Complete la información del paciente y su historial inicial.</p>
                </div>

                <div class="card-body p-5">
                    <form action="{{ route('patients.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 border-end">
                                <h5 class="text-primary mb-3">Datos Personales</h5>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Nombre(s)</label>
                                    <input type="text" name="nombre" class="form-control bg-light" required placeholder="Ej. Juan Carlos">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Apellidos</label>
                                    <input type="text" name="apellido" class="form-control bg-light" required placeholder="Ej. Pérez López">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Teléfono de Contacto</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                                        <input type="text" name="telefono" class="form-control bg-light" required placeholder="555-0000-000">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 ps-md-4">
                                <h5 class="text-danger mb-3">Antecedentes Médicos</h5>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Alergias Conocidas</label>
                                    <textarea name="alergias" class="form-control" rows="2" placeholder="Describa alergias a medicamentos o alimentos..."></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Historial Clínico / Padecimientos</label>
                                    <textarea name="historial_clinico" class="form-control" rows="5" placeholder="Antecedentes familiares, enfermedades crónicas, cirugías previas..."></textarea>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('patients.index') }}" class="btn btn-secondary px-4">Cancelar</a>
                            <button type="submit" class="btn btn-primary px-4 shadow">
                                <i class="bi bi-save me-1"></i> Guardar Expediente
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection