<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\DoctorWebController;
use App\Http\Controllers\DoctorProfileController;
// Eliminamos: use Exception;

class ProfileRouterController extends Controller
{
    // NO HAY BLOQUE TRY-CATCH
    public function show($id, Request $request)
    {
        // Lógica para determinar si se usa Blade (Punto 3)
        if ($request->has('view') && $request->get('view') === 'blade') {
            // Si hay un error aquí (ej. DB), Laravel lo mostrará
            return (new DoctorWebController)->show($id);
        }

        // Lógica para Inertia (Punto Extra 1)
        // Si hay un error aquí (ej. DB), Laravel lo mostrará
        return (new DoctorProfileController)->show($id);
    }
}
