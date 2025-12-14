<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DoctorController;
use Inertia\Inertia;

// Ruta principal de Inertia/Vue
Route::get('/', function () {
    return Inertia::render('Welcome');
});

// Ruta para Vue/Inertia (tu aplicación web principal)
Route::get('/doctors/{id}', function ($id) {
    $doctor = \App\Models\Doctor::findOrFail($id);

    // JSON-LD estructurado para pasar a Vue
    $jsonLd = [
        "@context" => "https://schema.org",
        "@type" => "Physician",
        "@id" => url("/api/doctors/{$id}"),
        "identifier" => $doctor->id,
        "name" => $doctor->name,
        "email" => $doctor->email,
        "telephone" => $doctor->phone,
        "medicalSpecialty" => $doctor->specialty ?? 'General',
        "url" => url("/doctors/{$id}")
    ];

    return Inertia::render('DoctorProfile', [
        'doctor' => $doctor,
        'jsonLd' => $jsonLd
    ]);
})->name('doctors.show');

// Ruta para vista Blade tradicional (solo si la necesitas)
Route::get('/doctors/{id}/blade', function ($id) {
    $doctor = \App\Models\Doctor::findOrFail($id);
    return view('doctors.show', compact('doctor'));
})->name('doctors.show.blade');

// Ruta para ver JSON-LD en navegador (formateado bonito)
Route::get('/doctors/{id}/jsonld', function ($id) {
    $doctor = \App\Models\Doctor::findOrFail($id);

    $jsonLd = [
        "@context" => "https://schema.org",
        "@type" => "Physician",
        "@id" => url("/api/doctors/{$id}"),
        "identifier" => $doctor->id,
        "name" => $doctor->name,
        "email" => $doctor->email,
        "telephone" => $doctor->phone,
        "medicalSpecialty" => $doctor->specialty ?? 'General',
        "url" => url("/doctors/{$id}")
    ];

    return response()->json($jsonLd, 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        ->header('Content-Type', 'application/ld+json');
})->name('doctors.show.jsonld');

Route::get('/doctors-vue', function () {
    return Inertia::render('Doctors/Index');
})->name('doctors.vue');

// Ruta para vista Vue de perfil de doctor
Route::get('/doctors-vue/{id}', function ($id) {
    return Inertia::render('DoctorProfile', [
        'doctorId' => $id
    ]);
})->name('doctor.profile.vue');
