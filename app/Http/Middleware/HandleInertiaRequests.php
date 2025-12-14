<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * Apunta al archivo de layout principal: resources/views/layout/app.blade.php
     * AHORA ES: resources/views/app.blade.php (por su acción de moverlo)
     */
    protected $rootView = 'app'; // <--- ¡CORRECCIÓN CRÍTICA! Antes era 'layout.app'

    /**
     * Determina la versión de los assets.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define las propiedades que se comparten por defecto con todos los componentes Vue.
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            // Aquí se pueden añadir datos compartidos globalmente si fuera necesario
        ];
    }
}
