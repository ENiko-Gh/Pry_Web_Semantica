<?php

namespace App\Http\Controllers;

use App\Models\Specialty;
use Illuminate\Http\Request;

class SpecialtyController extends BaseApiController
{
    public function index()
    {
        try {
            $specialties = Specialty::withCount('doctors')->get();

            $jsonLd = [
                '@context' => [
                    'https://schema.org',
                    'https://health-lifesci.schema.org'
                ],
                '@type' => ['ItemList', 'MedicalEntity'],
                '@id' => url('/api/v1/specialties'),
                'name' => 'Especialidades Médicas Disponibles',
                'description' => 'Catálogo completo de especialidades médicas ofrecidas en la clínica',
                'numberOfItems' => $specialties->count(),
                'itemListElement' => $specialties->map(function ($specialty, $index) {
                    return [
                        '@type' => 'ListItem',
                        'position' => $index + 1,
                        'item' => [
                            '@type' => 'MedicalSpecialty',
                            '@id' => url("/api/v1/specialties/{$specialty->id}"),
                            'identifier' => [
                                '@type' => 'PropertyValue',
                                'propertyID' => 'specialty_id',
                                'value' => (string)$specialty->id
                            ],
                            'name' => $specialty->name,
                            'description' => $specialty->description,
                            'alternateName' => $specialty->abbreviation ?? null,
                            'code' => $specialty->code,
                            'recognizingAuthority' => $specialty->authority ?? 'Secretaría de Salud',
                            'study' => [
                                '@type' => 'MedicalStudy',
                                'name' => $specialty->study_program ?? null
                            ],
                            'url' => url("/api/v1/specialties/{$specialty->id}"),
                            'sameAs' => $specialty->external_links ?? [],
                            'numberOfDoctors' => $specialty->doctors_count,
                            'image' => $specialty->image ? [
                                '@type' => 'ImageObject',
                                'url' => url($specialty->image),
                                'caption' => $specialty->name
                            ] : null
                        ]
                    ];
                })->toArray(),
                'links' => [
                    'self' => url('/api/v1/specialties'),
                    'profile' => 'https://schema.org/MedicalSpecialty',
                    'search' => [
                        'href' => url('/api/v1/specialties/search'),
                        'templated' => true,
                        'method' => 'GET'
                    ]
                ]
            ];

            return $this->jsonLdResponse($jsonLd);
        } catch (\Exception $e) {
            return $this->jsonLdError('Error al obtener especialidades: ' . $e->getMessage(), 500);
        }
    }

    public function show($id)
    {
        try {
            $specialty = Specialty::with(['doctors' => function ($query) {
                $query->where('role', 'medico');
            }])->findOrFail($id);

            $jsonLd = [
                '@context' => [
                    'https://schema.org',
                    'https://health-lifesci.schema.org'
                ],
                '@type' => 'MedicalSpecialty',
                '@id' => url("/api/v1/specialties/{$specialty->id}"),
                'identifier' => [
                    [
                        '@type' => 'PropertyValue',
                        'propertyID' => 'specialty_id',
                        'value' => (string)$specialty->id
                    ],
                    [
                        '@type' => 'PropertyValue',
                        'propertyID' => 'medical_specialty_code',
                        'value' => $specialty->code
                    ]
                ],
                'name' => $specialty->name,
                'description' => $specialty->description,
                'alternateName' => $specialty->abbreviation ?? null,
                'additionalType' => $specialty->category ?? 'Clinical',
                'code' => [
                    '@type' => 'MedicalCode',
                    'codeValue' => $specialty->code,
                    'codingSystem' => $specialty->coding_system ?? 'CIESS'
                ],
                'recognizingAuthority' => [
                    '@type' => 'Organization',
                    'name' => $specialty->authority ?? 'Secretaría de Salud',
                    'url' => $specialty->authority_url ?? null
                ],
                'relevantSpecialty' => $specialty->related_specialties ?
                    array_map('trim', explode(',', $specialty->related_specialties)) : null,
                'study' => [
                    '@type' => 'MedicalStudy',
                    'name' => $specialty->study_program ?? null,
                    'duration' => $specialty->training_duration ?? null,
                    'educationalCredentialAwarded' => $specialty->certification ?? 'Medical Specialist'
                ],
                'bodyLocation' => $specialty->body_system ?? null,
                'guideline' => $specialty->guidelines ? [
                    '@type' => 'MedicalGuideline',
                    'name' => 'Clinical Guidelines',
                    'url' => $specialty->guidelines
                ] : null,
                'drug' => $specialty->common_medications ?
                    array_map(function ($drug) {
                        return [
                            '@type' => 'Drug',
                            'name' => trim($drug)
                        ];
                    }, explode(',', $specialty->common_medications)) : null,
                'procedure' => $specialty->common_procedures ?
                    array_map(function ($procedure) {
                        return [
                            '@type' => 'MedicalProcedure',
                            'name' => trim($procedure)
                        ];
                    }, explode(',', $specialty->common_procedures)) : null,
                'recognizingCountry' => $specialty->recognized_countries ?? 'Mexico',
                'legalStatus' => $specialty->legal_status ?? 'Recognized',
                'establishmentDate' => $specialty->established_date,
                'founder' => $specialty->founder ?? null,
                'numberOfDoctors' => $specialty->doctors->count(),
                'doctors' => $specialty->doctors->map(function ($doctor) {
                    return [
                        '@type' => 'Physician',
                        '@id' => url("/api/v1/doctors/{$doctor->id}"),
                        'name' => $doctor->name,
                        'givenName' => $doctor->first_name ?? '',
                        'familyName' => $doctor->last_name ?? '',
                        'email' => $doctor->email,
                        'telephone' => $doctor->phone,
                        'image' => $doctor->avatar ? url($doctor->avatar) : null,
                        'worksFor' => [
                            '@type' => 'Hospital',
                            'name' => $doctor->name_afiliation ?? 'Clínica Salud Integral'
                        ],
                        'url' => url("/doctors/{$doctor->id}")
                    ];
                })->toArray(),
                'typicalTest' => $specialty->typical_tests ?
                    array_map(function ($test) {
                        return [
                            '@type' => 'MedicalTest',
                            'name' => trim($test)
                        ];
                    }, explode(',', $specialty->typical_tests)) : null,
                'signOrSymptom' => $specialty->common_symptoms ?
                    array_map(function ($symptom) {
                        return [
                            '@type' => 'MedicalSymptom',
                            'name' => trim($symptom)
                        ];
                    }, explode(',', $specialty->common_symptoms)) : null,
                'possibleTreatment' => $specialty->treatments ?
                    array_map(function ($treatment) {
                        return [
                            '@type' => 'MedicalTherapy',
                            'name' => trim($treatment)
                        ];
                    }, explode(',', $specialty->treatments)) : null,
                'primaryPrevention' => $specialty->prevention_methods,
                'riskFactor' => $specialty->risk_factors,
                'stage' => $specialty->stages,
                'possibleComplication' => $specialty->complications,
                'followup' => $specialty->followup_recommendations,
                'howPerformed' => $specialty->procedure_description,
                'preparation' => $specialty->preparation,
                'duration' => $specialty->procedure_duration,
                'hospitalization' => $specialty->hospitalization_required,
                'recoveryTime' => $specialty->recovery_time,
                'successRate' => $specialty->success_rate,
                'cost' => $specialty->average_cost ? [
                    '@type' => 'PriceSpecification',
                    'price' => $specialty->average_cost,
                    'priceCurrency' => 'MXN',
                    'eligibleQuantity' => [
                        '@type' => 'QuantitativeValue',
                        'value' => 1
                    ]
                ] : null,
                'serviceArea' => [
                    '@type' => 'GeoCircle',
                    'geoMidpoint' => [
                        '@type' => 'GeoCoordinates',
                        'latitude' => $specialty->latitude ?? 19.4326,
                        'longitude' => $specialty->longitude ?? -99.1332
                    ],
                    'geoRadius' => $specialty->service_radius ?? '100 km'
                ],
                'availableService' => [
                    '@type' => 'Service',
                    'name' => $specialty->name,
                    'description' => $specialty->description,
                    'provider' => [
                        '@type' => 'MedicalOrganization',
                        'name' => 'Clínica Salud Integral',
                        'url' => url('/')
                    ]
                ],
                'hoursAvailable' => [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                    'opens' => '09:00:00',
                    'closes' => '18:00:00'
                ],
                'contactPoint' => [
                    '@type' => 'ContactPoint',
                    'contactType' => 'customer service',
                    'telephone' => '+52-55-1234-5678',
                    'email' => 'especialidades@clinicasalud.com',
                    'availableLanguage' => ['Spanish', 'English']
                ],
                'image' => $specialty->image ? [
                    '@type' => 'ImageObject',
                    'url' => url($specialty->image),
                    'caption' => $specialty->name,
                    'thumbnail' => $specialty->thumbnail ? url($specialty->thumbnail) : null
                ] : null,
                'url' => url("/api/v1/specialties/{$specialty->id}"),
                'sameAs' => $specialty->external_links ?? [],
                'mainEntityOfPage' => [
                    '@type' => 'WebPage',
                    '@id' => url("/specialties/{$specialty->id}"),
                    'breadcrumb' => [
                        '@type' => 'BreadcrumbList',
                        'itemListElement' => [
                            [
                                '@type' => 'ListItem',
                                'position' => 1,
                                'item' => ['@id' => url('/'), 'name' => 'Inicio']
                            ],
                            [
                                '@type' => 'ListItem',
                                'position' => 2,
                                'item' => ['@id' => url('/specialties'), 'name' => 'Especialidades']
                            ],
                            [
                                '@type' => 'ListItem',
                                'position' => 3,
                                'item' => ['@id' => url("/specialties/{$specialty->id}"), 'name' => $specialty->name]
                            ]
                        ]
                    ]
                ],
                'potentialAction' => [
                    [
                        '@type' => 'SearchAction',
                        'name' => 'Buscar doctores en esta especialidad',
                        'target' => [
                            '@type' => 'EntryPoint',
                            'urlTemplate' => url("/api/v1/doctors?specialty={$specialty->id}"),
                            'actionPlatform' => ['http://schema.org/DesktopWebPlatform']
                        ]
                    ],
                    [
                        '@type' => 'BookAction',
                        'name' => 'Agendar cita en esta especialidad',
                        'target' => [
                            '@type' => 'EntryPoint',
                            'urlTemplate' => url("/appointments/create?specialty={$specialty->id}"),
                            'actionPlatform' => ['http://schema.org/DesktopWebPlatform']
                        ]
                    ]
                ],
                'links' => $this->generateHateoasLinks('specialties', $specialty->id, [
                    'doctors' => [
                        'href' => url("/api/v1/specialties/{$specialty->id}/doctors"),
                        'type' => 'application/ld+json'
                    ],
                    'appointments' => [
                        'href' => url("/api/v1/specialties/{$specialty->id}/appointments"),
                        'type' => 'application/ld+json'
                    ],
                    'statistics' => [
                        'href' => url("/api/v1/specialties/{$specialty->id}/statistics"),
                        'type' => 'application/ld+json'
                    ]
                ])
            ];

            return $this->jsonLdResponse($jsonLd);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return $this->jsonLdError("Especialidad con ID {$id} no encontrada", 404);
        } catch (\Exception $e) {
            return $this->jsonLdError('Error interno del servidor: ' . $e->getMessage(), 500);
        }
    }
}
