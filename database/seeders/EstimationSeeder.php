<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Estimation;
use App\Models\Booking;

class EstimationSeeder extends Seeder
{
    public function run()
    {
        $comments = [null, 'تقييم ممتاز', 'خدمة جيدة', 'متوسط', 'يحتاج لتحسين'];
        $bookings = Booking::all();
        $count = 0;
        foreach ($bookings as $booking) {
            if ($count >= 30) break;
            Estimation::create([
                'booking_id' => $booking->id,
                'doctor_id' => $booking->doctor_id,
                'patient_id' => $booking->patient_id,
                'value' => rand(1, 5),
                'comment' => $comments[array_rand($comments)],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $count++;
        }
    }
}
