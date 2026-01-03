<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\Patient;
use App\Models\Appointment;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// ESTA es la ruta que usa tu gráfica
Route::get('/stats', function () {
    // Contamos los datos reales de tu base de datos
    $total_doctors = User::where('role', 'doctor')->count();
    $total_patients = Patient::count();
    $total_appointments = Appointment::count();
    $pending_appointments = Appointment::where('estado', 'pendiente')->count();

    // Devolvemos JSON limpio
    return response()->json([
        'status' => 'success',
        'data' => [
            'total_doctors' => $total_doctors,
            'total_patients' => $total_patients,
            'total_appointments' => $total_appointments,
            'pending_appointments' => $pending_appointments,
        ]
    ]);
});