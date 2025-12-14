<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;

class DoctorController extends Controller
{
    /**
     * GET /api/doctors - Lista todos los doctores
     */
    public function index(): JsonResponse
    {
        try {
            $doctors = User::where('role', 'medico')
                ->with(['specialty'])
                ->get();

            $jsonLd = [
                '@context' => 'https://schema.org',
                '@type' => 'MedicalOrganization',
                'name' => 'Directorio Médico - Clínica Salud Integral',
                'description' => 'Lista de médicos especialistas disponibles para consulta',
                'url' => url('/api/doctors'),
                'employee' => $doctors->map(function ($doctor, $index) {
                    return [
                        '@type' => 'Physician',
                        'name' => $doctor->name,
                        'givenName' => $doctor->first_name ?? '',
                        'familyName' => $doctor->last_name ?? '',
                        'email' => $doctor->email,
                        'telephone' => $doctor->phone,
                        'image' => $doctor->avatar ? url($doctor->avatar) : null,
                        'medicalSpecialty' => $doctor->specialty ? [
                            '@type' => 'MedicalSpecialty',
                            'name' => $doctor->specialty->name,
                            'description' => $doctor->specialty->description ?? null
                        ] : null,
                        'worksFor' => [
                            '@type' => 'Hospital',
                            'name' => $doctor->name_afiliation ?? 'Clínica Salud Integral'
                        ],
                        'url' => url("/api/doctors/{$doctor->id}")
                    ];
                })->toArray()
            ];

            return response()->json($jsonLd, 200, [], JSON_UNESCAPED_SLASHES);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al obtener la lista de doctores',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/doctors/{id} - Muestra un doctor específico
     */
    public function show($id): JsonResponse
    {
        try {
            $doctor = User::where('role', 'medico')
                ->with(['specialty', 'appointments', 'patients'])
                ->findOrFail($id);

            $jsonLd = $this->generateDoctorJsonLd($doctor);

            return response()->json($jsonLd, 200, [], JSON_UNESCAPED_SLASHES);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'error' => 'Doctor no encontrado',
                'id' => $id
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error interno del servidor',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Genera estructura JSON-LD completa para un doctor
     */
    private function generateDoctorJsonLd(User $doctor): array
    {
        $specialty = $doctor->specialty;

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'Physician',
            '@id' => url("/api/doctors/{$doctor->id}"),
            'identifier' => $doctor->id,
            'name' => $doctor->name,
            'givenName' => $doctor->first_name ?? '',
            'familyName' => $doctor->last_name ?? '',
            'additionalName' => $doctor->middle_name ?? '',
            'honorificPrefix' => 'Dr.',
            'description' => $doctor->bio ?? 'Médico especialista certificado',
            'disambiguatingDescription' => "Médico " . ($specialty->name ?? 'general') . " en " . ($doctor->name_afiliation ?? 'Clínica Salud Integral'),
            'image' => $doctor->avatar ? [
                '@type' => 'ImageObject',
                'url' => url($doctor->avatar),
                'caption' => "Foto del Dr. {$doctor->name}"
            ] : null,
            'email' => $doctor->email,
            'telephone' => $doctor->phone,
            'faxNumber' => $doctor->fax ?? null,
            'gender' => $doctor->gender ?? 'Unknown',
            'birthDate' => $doctor->birth_date ?? null,
            'nationality' => $doctor->nationality ?? 'Mexicana',
            'address' => $doctor->address ? [
                '@type' => 'PostalAddress',
                'streetAddress' => $doctor->address,
                'addressLocality' => $doctor->city ?? '',
                'addressRegion' => $doctor->state ?? '',
                'postalCode' => $doctor->postal_code ?? '',
                'addressCountry' => $doctor->country ?? 'MX'
            ] : null,
            'medicalSpecialty' => $specialty ? [
                '@type' => 'MedicalSpecialty',
                'name' => $specialty->name,
                'description' => $specialty->description,
                'code' => $specialty->code ?? '',
                'recognizingAuthority' => $specialty->authority ?? 'Secretaría de Salud',
                'url' => url("/api/specialties/{$specialty->id}")
            ] : [
                '@type' => 'MedicalSpecialty',
                'name' => 'Medicina General',
                'description' => 'Atención primaria de salud'
            ],
            'worksFor' => [
                '@type' => 'Hospital',
                'name' => $doctor->name_afiliation ?? 'Clínica Salud Integral',
                'department' => $specialty->name ?? 'Medicina General',
                'address' => $doctor->clinic_address ?? null,
                'telephone' => $doctor->clinic_phone ?? null,
                'url' => $doctor->clinic_website ?? url('/')
            ],
            'memberOf' => [
                '@type' => 'ProfessionalOrganization',
                'name' => 'Colegio de Médicos',
                'membershipNumber' => $doctor->college_number ?? null
            ],
            'hasCredential' => [
                '@type' => 'EducationalOccupationalCredential',
                'credentialCategory' => 'MedicalLicense',
                'recognizedBy' => 'Secretaría de Salud',
                'validIn' => 'México',
                'validFrom' => $doctor->license_issue_date ?? null,
                'validUntil' => $doctor->license_expiry_date ?? null
            ],
            'knowsLanguage' => $doctor->languages ? array_map(function ($lang) {
                return [
                    '@type' => 'Language',
                    'name' => trim($lang),
                    'alternateName' => strtoupper(trim($lang))
                ];
            }, explode(',', $doctor->languages)) : [
                [
                    '@type' => 'Language',
                    'name' => 'Español',
                    'alternateName' => 'ES'
                ]
            ],
            'availableService' => [
                '@type' => 'MedicalProcedure',
                'name' => 'Consulta Médica',
                'description' => 'Consulta de diagnóstico y tratamiento',
                'procedureType' => 'DiagnosticProcedure',
                'followup' => 'Control de seguimiento recomendado'
            ],
            'hoursAvailable' => $doctor->availability ? [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'opens' => '09:00:00',
                'closes' => '18:00:00'
            ] : null,
            'priceRange' => '$$',
            'paymentAccepted' => ['Cash', 'Credit Card', 'Insurance'],
            'currenciesAccepted' => 'MXN',
            'url' => url("/api/doctors/{$doctor->id}"),
            'sameAs' => array_filter([
                $doctor->website,
                $doctor->linkedin_profile,
                $doctor->twitter_profile,
                $doctor->facebook_profile
            ])
        ];

        return $jsonLd;
    }

    /**
     * GET /api/doctors/{id}/appointments - Citas de un doctor
     */
    public function getDoctorAppointments($id): JsonResponse
    {
        try {
            $doctor = User::where('role', 'medico')->findOrFail($id);
            $appointments = $doctor->appointments()->with(['patient'])->get();

            $jsonLd = [
                '@context' => 'https://schema.org',
                '@type' => 'ItemList',
                '@id' => url("/api/doctors/{$id}/appointments"),
                'name' => "Citas del Dr. {$doctor->name}",
                'numberOfItems' => $appointments->count(),
                'itemListElement' => $appointments->map(function ($appointment, $index) {
                    return [
                        '@type' => 'ListItem',
                        'position' => $index + 1,
                        'item' => [
                            '@type' => 'MedicalAppointment',
                            'startDate' => $appointment->appointment_date,
                            'status' => $appointment->status,
                            'patient' => [
                                '@type' => 'Patient',
                                'name' => $appointment->patient->name
                            ]
                        ]
                    ];
                })->toArray()
            ];

            return response()->json($jsonLd, 200, [], JSON_UNESCAPED_SLASHES);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al obtener citas',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/doctors/{id}/patients - Pacientes de un doctor
     */
    public function getDoctorPatients($id): JsonResponse
    {
        try {
            $doctor = User::where('role', 'medico')->findOrFail($id);
            $patients = $doctor->patients()->distinct()->get();

            $jsonLd = [
                '@context' => 'https://schema.org',
                '@type' => 'ItemList',
                '@id' => url("/api/doctors/{$id}/patients"),
                'name' => "Pacientes del Dr. {$doctor->name}",
                'numberOfItems' => $patients->count(),
                'itemListElement' => $patients->map(function ($patient, $index) {
                    return [
                        '@type' => 'ListItem',
                        'position' => $index + 1,
                        'item' => [
                            '@type' => 'Patient',
                            'name' => $patient->name,
                            'lastVisit' => $patient->last_appointment_date ?? null
                        ]
                    ];
                })->toArray()
            ];

            return response()->json($jsonLd, 200, [], JSON_UNESCAPED_SLASHES);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al obtener pacientes',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/doctors/{id}/json-ld - JSON-LD específico para validación
     */
    public function showJsonLd($id): JsonResponse
    {
        try {
            $doctor = User::where('role', 'medico')
                ->with(['specialty'])
                ->findOrFail($id);

            $jsonLd = $this->generateDoctorJsonLd($doctor);

            return response()->json($jsonLd, 200, [
                'Content-Type' => 'application/ld+json'
            ], JSON_UNESCAPED_SLASHES);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                '@context' => 'https://schema.org',
                '@type' => 'Error',
                'error' => "Doctor con ID {$id} no encontrado"
            ], 404);
        }
    }
}
