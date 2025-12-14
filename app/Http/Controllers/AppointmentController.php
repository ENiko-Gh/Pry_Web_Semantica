<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\JsonResponse;

class AppointmentController extends Controller
{
    public function index(): JsonResponse
    {
        try {
            // Cargar relaciones que existen, como 'patient' y 'doctor'
            $appointments = Appointment::with(['patient', 'doctor'])->get();

            $jsonLd = [
                '@context' => 'https://schema.org',
                '@type' => 'ItemList',
                'name' => 'Citas Médicas',
                'numberOfItems' => $appointments->count(),
                'itemListElement' => $appointments->map(function ($appointment, $index) {
                    return [
                        '@type' => 'MedicalAppointment',
                        'position' => $index + 1,
                        'startDate' => $appointment->appointment_date,
                        'status' => $appointment->status,
                        'patient' => [
                            '@type' => 'Patient',
                            'name' => $appointment->patient->name
                        ],
                        'physician' => [
                            '@type' => 'Physician',
                            'name' => $appointment->doctor->name
                        ]
                    ];
                })->toArray()
            ];

            return response()->json($jsonLd);
        } catch (\Exception $e) {
            return response()->json([
                '@context' => 'https://schema.org',
                '@type' => 'Error',
                'error' => 'Error al obtener citas',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id): JsonResponse
    {
        try {
            // Cargar relaciones que existen
            $appointment = Appointment::with(['patient', 'doctor'])->findOrFail($id);

            $jsonLd = [
                '@context' => 'https://schema.org',
                '@type' => 'MedicalAppointment',
                'name' => "Cita #{$appointment->id}",
                'startDate' => $appointment->appointment_date,
                'status' => $appointment->status,
                'patient' => [
                    '@type' => 'Patient',
                    'name' => $appointment->patient->name,
                    'url' => url("/api/patients/{$appointment->patient->id}")
                ],
                'physician' => [
                    '@type' => 'Physician',
                    'name' => $appointment->doctor->name,
                    'url' => url("/api/doctors/{$appointment->doctor->id}")
                ],
                'description' => $appointment->reason ?? 'Consulta médica',
                'url' => url("/api/appointments/{$appointment->id}")
            ];

            return response()->json($jsonLd);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                '@context' => 'https://schema.org',
                '@type' => 'Error',
                'error' => 'Cita no encontrada',
                'message' => "No existe una cita con ID {$id}"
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
