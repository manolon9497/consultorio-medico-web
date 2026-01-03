<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    // 1. Mostrar agenda de citas
    public function index()
{
    $user = Auth::user();

    if ($user->role === 'admin') {
        // Admin: Ve las citas de TODO el hospital
        $appointments = Appointment::with(['patient', 'doctor'])->orderBy('fecha_cita', 'asc')->get();
    } else {
        // Doctor: Solo ve las citas asignadas a él
        $appointments = Appointment::where('user_id', $user->id)
                                   ->with(['patient', 'doctor'])
                                   ->orderBy('fecha_cita', 'asc')
                                   ->get();
    }

    return view('appointments.index', compact('appointments'));
}

    // 2. Formulario de nueva cita (Necesita lista de pacientes)
    public function create()
    {
        $patients = Patient::all();
        return view('appointments.create', compact('patients'));
    }

    // 3. Guardar cita
    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required',
            'fecha_cita' => 'required|date',
            'motivo' => 'required'
        ]);

        Appointment::create([
            'patient_id' => $request->patient_id,
            'user_id' => Auth::id(), // Asigna al médico logueado
            'fecha_cita' => $request->fecha_cita,
            'motivo' => $request->motivo,
            'estado' => 'pendiente'
        ]);

        return redirect()->route('appointments.index')->with('success', 'Cita agendada.');
    }
}