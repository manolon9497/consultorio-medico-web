<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'apellido', 'telefono', 'alergias'];

    // Un paciente puede tener muchas citas
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}