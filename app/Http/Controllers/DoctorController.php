<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorController extends Controller
{
    public function index()
    {
        // SEGURIDAD: Si no es Admin, lo sacamos de aquí
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Acceso no autorizado.');
        }

        // Traemos a todos los usuarios (Doctores y Admins)
        $doctors = User::all();
        
        return view('doctors.index', compact('doctors'));
    }
}