<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Appointment;
use App\Models\User;
use App\Models\Patient;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = User::where('role', 'medico')->take(3)->pluck('id');
        $patients = Patient::take(3)->pluck('id');

        foreach (range(1, 5) as $_) {
            Appointment::create([
                'doctor_id' => $doctors->random(),
                'patient_id' => $patients->random(),
                'appointment_date' => now()->addDays(rand(1, 10)),
                'status' => 'confirmada'
            ]);
        }
    }
}
