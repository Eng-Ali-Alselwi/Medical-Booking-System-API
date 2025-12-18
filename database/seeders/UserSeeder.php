<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        $names = [
            'محمد عبدالعزيز', 'سارة إبراهيم', 'أحمد يوسف', 'ليلى محمود', 'خالد سمير',
            'منى فؤاد', 'فاطمة حسن', 'يوسف علي', 'ريم سعيد', 'سامي عبدالله',
            'هند خالد', 'علياء محمد', 'حسن مصطفى', 'داليا سامي', 'محمود فهد',
            'سلمى عادل', 'طارق حسين', 'ياسمين أحمد', 'جمال فوزي', 'نور الدين عمر'
        ];
        foreach ($names as $i => $name) {
            User::create([
                'name' => $name,
                'email' => 'patient'.($i+1).'@example.com',
                'password' => Hash::make('patient123'),
                'role' => 'patient',
                'phone' => '010'.str_pad($i+1, 8, '0', STR_PAD_LEFT),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
