<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\JsonResponse;

class PatientController extends Controller
{
    public function index(): JsonResponse
    {
        try {
            $patients = Patient::all();

            $jsonLd = [
                '@context' => 'https://schema.org',
                '@type' => 'ItemList',
                'name' => 'Pacientes Registrados',
                'description' => 'Lista de pacientes en formato JSON-LD',
                'numberOfItems' => $patients->count(),
                'itemListElement' => $patients->map(function ($patient, $index) {
                    return [
                        '@type' => 'ListItem',
                        'position' => $index + 1,
                        'item' => [
                            '@type' => 'Patient',
                            '@id' => url("/api/patients/{$patient->id}"),
                            'identifier' => $patient->id,
                            'name' => $patient->name,
                            'email' => $patient->email,
                            'telephone' => $patient->phone,
                            'birthDate' => $patient->birth_date,
                            'url' => url("/api/patients/{$patient->id}")
                        ]
                    ];
                })->toArray()
            ];

            return response()->json($jsonLd, 200, [], JSON_UNESCAPED_SLASHES);
        } catch (\Exception $e) {
            return response()->json([
                '@context' => 'https://schema.org',
                '@type' => 'Error',
                'error' => 'Error al obtener pacientes',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id): JsonResponse
    {
        try {
            $patient = Patient::findOrFail($id);

            $jsonLd = [
                '@context' => 'https://schema.org',
                '@type' => 'Patient',
                '@id' => url("/api/patients/{$patient->id}"),
                'identifier' => $patient->id,
                'name' => $patient->name,
                'email' => $patient->email,
                'telephone' => $patient->phone,
                'birthDate' => $patient->birth_date,
                'address' => $patient->address ? [
                    '@type' => 'PostalAddress',
                    'streetAddress' => $patient->address
                ] : null,
                'url' => url("/api/patients/{$patient->id}")
            ];

            return response()->json($jsonLd, 200, [], JSON_UNESCAPED_SLASHES);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                '@context' => 'https://schema.org',
                '@type' => 'Error',
                'error' => 'Paciente no encontrado',
                'message' => "No existe un paciente con ID {$id}"
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                '@context' => 'https://schema.org',
                '@type' => 'Error',
                'error' => 'Error interno del servidor',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
