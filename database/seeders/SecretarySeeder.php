<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Secretary;
use App\Models\User;
use App\Models\Clinic;
use Illuminate\Support\Facades\Hash;

class SecretarySeeder extends Seeder
{
    public function run()
    {
        $names = ['سعاد علي', 'منى سمير', 'هالة فؤاد', 'سحر حسن', 'أمينة يوسف'];
        $clinics = Clinic::all();
        for ($i = 0; $i < 5; $i++) {
            $user = User::create([
                'name' => $names[$i],
                'email' => 'secretary'.($i+1).'@example.com',
                'password' => Hash::make('secretary123'),
                'role' => 'secretary',
                'phone' => '014'.str_pad($i+1, 8, '0', STR_PAD_LEFT),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            Secretary::create([
                'user_id' => $user->id,
                'doctor_id' => $clinics[$i % $clinics->count()]->doctor_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
