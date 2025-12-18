<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WorkTime;
use App\Models\Doctor;

class WorkTimeSeeder extends Seeder
{
    public function run()
    {
        $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $doctors = Doctor::all();
        foreach ($doctors as $doctor) {
            foreach ($days as $day) {
                WorkTime::create([
                    'entity_type' => 'doctor',
                    'entity_id' => $doctor->id,
                    'day' => $day,
                    'start_time' => '08:00:00',
                    'end_time' => '14:00:00',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                WorkTime::create([
                    'entity_type' => 'doctor',
                    'entity_id' => $doctor->id,
                    'day' => $day,
                    'start_time' => '16:00:00',
                    'end_time' => '20:00:00',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
