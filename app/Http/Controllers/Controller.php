<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController; // <--- Esta línea es la clave

class Controller extends BaseController // <--- Aquí heredamos los poderes antiguos
{
    use AuthorizesRequests, ValidatesRequests;
}