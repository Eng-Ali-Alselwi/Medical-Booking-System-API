<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Booking;
use App\Models\User;
use App\Models\Clinic;
use App\Models\Doctor;
use Carbon\Carbon;

class BookingSeeder extends Seeder
{
    public function run()
    {
        $statuses = ['confirmed', 'pending', 'canceled'];
        $patients = User::where('role', 'patient')->get();
        $clinics = Clinic::all();
        $doctors = Doctor::all();
        for ($i = 0; $i < 30; $i++) {
            $patient = $patients[$i % $patients->count()];
            $clinic = $clinics[$i % $clinics->count()];
            $doctor = $doctors->where('id', $clinic->doctor_id)->first();
            $status = $statuses[$i % 3];
            $booking_date = Carbon::now()->addDays(rand(-10, 10))->toDateString();
            $examination_date = Carbon::parse($booking_date)->addHours(rand(8, 16));
            $is_confirmed = $status === 'confirmed';
            $is_treated = $status === 'confirmed' && rand(0,1);
            $canceled_by_doctor = $status === 'canceled' ? Carbon::parse($booking_date)->addHours(rand(1, 5)) : null;
            Booking::create([
                'doctor_id' => $doctor->id,
                'patient_id' => $patient->id,
                'clinic_id' => $clinic->id,
                'booking_date' => $booking_date,
                'examination_date' => $examination_date,
                'payment_type' => rand(0,1) ? 'local' : 'remote',
                'is_confirmed' => $is_confirmed,
                'is_treated' => $is_treated,
                'canceled_by_doctor' => $canceled_by_doctor,
                'depositor_name' => $is_confirmed ? $patient->name : null,
                'bank_account_number' => $is_confirmed ? '1234567890' . $i : null,
                'retriever_name' => $is_treated ? $patient->name : null,
                'retriever_account' => $is_treated ? '9876543210' . $i : null,
                'patient_name' => $patient->name,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
