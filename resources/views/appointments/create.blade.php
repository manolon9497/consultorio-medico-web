@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Agendar Cita</h2>
    
    @if ($errors->any())
        <div class="alert alert-danger">Faltan datos obligatorios</div>
    @endif

    <form action="{{ route('appointments.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Seleccionar Paciente:</label>
            <select name="patient_id" class="form-select" required>
                @foreach($patients as $p)
                    <option value="{{ $p->id }}">{{ $p->nombre }} {{ $p->apellido }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Fecha y Hora:</label>
            <input type="datetime-local" name="fecha_cita" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Motivo:</label>
            <input type="text" name="motivo" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Guardar Cita</button>
    </form>
</div>
@endsection