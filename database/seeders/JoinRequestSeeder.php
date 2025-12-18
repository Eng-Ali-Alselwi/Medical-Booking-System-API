<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JoinRequest;
use App\Models\User;
use App\Models\Department;

class JoinRequestSeeder extends Seeder
{
    public function run()
    {
        $statuses = ['pending', 'approved', 'rejected'];
        $doctors = User::where('role', 'doctor')->get();
        $departments = Department::all();
        for ($i = 0; $i < 5; $i++) {
            JoinRequest::create([
                'user_id' => $doctors[$i % $doctors->count()]->id,
                'department_id' => $departments[$i % $departments->count()]->id,
                'clinic_name' => 'عيادة الانضمام ' . ($i+1),
                'clinic_phone' => '013'.str_pad($i+1, 8, '0', STR_PAD_LEFT),
                'clinic_address' => 'عنوان الانضمام ' . ($i+1),
                'bank_account' => 'SA'.rand(1000000000,9999999999),
                'status' => $statuses[$i % 3],
                'reviewed_at' => now()->subDays(rand(1, 30)),
                'created_at' => now()->subDays(rand(1, 30)),
                'updated_at' => now(),
            ]);
        }
    }
}


