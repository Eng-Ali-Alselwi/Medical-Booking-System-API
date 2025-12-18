<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Doctor;
use App\Models\User;
use App\Models\Department;
use Illuminate\Support\Facades\Hash;

class DoctorSeeder extends Seeder
{
    public function run()
    {
        $specializations = [
            'أمراض القلب', 'جراحة العيون', 'طب الأطفال', 'جراحة العظام', 'أمراض الجلدية',
            'أمراض الجهاز الهضمي', 'طب النساء والتوليد', 'طب الأعصاب', 'جراحة الأنف والأذن', 'طب الأورام'
        ];
        $departments = Department::all();
        for ($i = 0; $i < 10; $i++) {
            $user = User::create([
                'name' =>  $specializations[$i] . ' ' . chr(65+$i),
                'email' => 'doctor'.($i+1).'@example.com',
                'password' => Hash::make('doctor123'),
                'role' => 'doctor',
                'phone' => '011'.str_pad($i+1, 8, '0', STR_PAD_LEFT),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            Doctor::create([
                'user_id' => $user->id,
                'years_experience' => rand(3, 25),
                'description' => 'طبيب متخصص في ' . $specializations[$i],
                'amount' => rand(200, 500),
                'num_patients' => rand(21, 40),
                'image' => null,
                'department_id' => $departments[$i % $departments->count()]->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
