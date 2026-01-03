<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
// Importamos los controladores para que Laravel los encuentre sí o sí
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DoctorController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Rutas de Autenticación (Login/Registro)
Auth::routes();

// Grupo Protegido: Solo entran usuarios logueados
Route::middleware(['auth'])->group(function () {
    
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    
    // Rutas automáticas para Pacientes y Citas
    Route::resource('patients', PatientController::class);
    Route::resource('appointments', AppointmentController::class);
    // Ruta para ver el personal médico (Solo Admin)
    Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');

});