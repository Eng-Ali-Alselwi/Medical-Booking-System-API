<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Absence;
use App\Models\Doctor;
use Carbon\Carbon;

class AbsenceSeeder extends Seeder
{
    public function run()
    {
        $reasons = ['إجازة سنوية', 'مؤتمر طبي', 'ظرف عائلي', 'إجازة مرضية', 'دورة تدريبية'];
        $doctors = Doctor::all();
        for ($i = 0; $i < 5; $i++) {
            $doctor = $doctors[$i % $doctors->count()];
            $start = Carbon::now()->addDays(rand(-20, 0));
            $end = (clone $start)->addDays(rand(1, 5));
            Absence::create([
                'doctor_id' => $doctor->id,
                'from_date' => $start->toDateString(),
                'to_date' => $end->toDateString(),
                'from_time' => '08:00:00',
                'to_time' => '14:00:00',
                'reason' => $reasons[$i],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
