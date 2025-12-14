<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; // NECESARIO PARA USAR factory()

class Doctor extends Model
{
    use HasFactory; // AÑADIR ESTA LÍNEA

    // Permite la asignación masiva de estos campos (necesario para el método create o factory)
    protected $fillable = ['id', 'name', 'email', 'specialty', 'phone', 'created_at', 'updated_at'];

    // Si su tabla solo tiene id, created_at, updated_at, use:
    // protected $guarded = []; // Esto permite llenar TODOS los campos.
}
