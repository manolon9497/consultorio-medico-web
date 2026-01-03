<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <--- ¡ESTA ES LA LÍNEA QUE FALTABA!

class PatientController extends Controller
{
    // 1. LISTAR PACIENTES (Con filtro de seguridad Admin vs Doctor)
    public function index()
    {
        $user = Auth::user(); // <--- Usamos Auth:: en lugar de auth()

        if ($user->role === 'admin') {
            // Si es Admin, ve TODOS los pacientes
            $patients = Patient::all();
        } else {
            // Si es Doctor, solo ve SUS pacientes
            $patients = Patient::where('user_id', $user->id)->get();
        }

        return view('patients.index', compact('patients'));
    }

    // 2. Mostrar formulario
    public function create()
    {
        return view('patients.create');
    }

    // 3. GUARDAR PACIENTE (Asignado al médico automáticamente)
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'apellido' => 'required',
            'telefono' => 'required',
        ]);

        $patient = new Patient();
        $patient->nombre = $request->nombre;
        $patient->apellido = $request->apellido;
        $patient->telefono = $request->telefono;
        $patient->alergias = $request->alergias;
        $patient->user_id = Auth::id(); // <--- Usamos Auth::id() aquí también
        $patient->save();

        return redirect()->route('patients.index')->with('success', 'Paciente registrado correctamente.');
    }
    
    // 4. Eliminar paciente
    public function destroy($id)
    {
        Patient::destroy($id);
        return redirect()->route('patients.index')->with('success', 'Paciente eliminado.');
    }
}