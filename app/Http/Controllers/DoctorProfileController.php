<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DoctorProfileController extends Controller
{
    public function show($id)
    {
        $doctor = User::where('role', 'doctor')->findOrFail($id);

        // -- 1. Construcción del JSON-LD (Web Semántica) --
        $jsonLd = [
            "@context" => "https://schema.org",
            "@type" => "Physician",
            "name" => $doctor->name,
            "telephone" => $doctor->phone,
            "medicalSpecialty" => $doctor->specialty ?? 'General',
            'url' => url('/doctors/' . $doctor->id)
        ];

        // -- 2. Devolver el componente Vue.js con los datos y el JSON-LD --
        return Inertia::render('DoctorProfile', [
            // Los datos se pasan como 'props' al componente DoctorProfile.vue
            'doctor' => [
                'name' => $doctor->name,
                'email' => $doctor->email,
                'specialty' => $doctor->specialty,
                'phone' => $doctor->phone,
                'affiliation' => $doctor->affiliation_name,
                'json_ld' => $jsonLd // JSON-LD listo para el Front-end
            ]
        ]);
    }
}
