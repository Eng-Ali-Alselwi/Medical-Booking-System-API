<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\Department;

class ClinicSeeder extends Seeder
{
    public function run()
    {
        $addresses = [
            'شارع النيل، القاهرة', 'شارع الجامعة، الجيزة', 'شارع الملك فهد، الرياض', 'شارع الأمير سلطان، جدة',
            'شارع المغرب العربي، الرباط', 'شارع الحبيب بورقيبة، تونس', 'شارع الاستقلال، عمان', 'شارع بغداد، دمشق',
            'شارع الجزائر، الجزائر العاصمة', 'شارع قرطاج، طرابلس'
        ];
        $doctors = Doctor::all();
        $departments = Department::all();
        for ($i = 0; $i < 10; $i++) {
            Clinic::create([
                'doctor_id' => $doctors[$i % $doctors->count()]->id,
                'name' => 'عيادة ' . ($i+1),
                'address' => $addresses[$i],
                'phone' => '012'.str_pad($i+1, 8, '0', STR_PAD_LEFT),
                'logo' => 'clinics/clinic'.($i+1).'.png',
                'bank_account' => 'SA'.rand(1000000000,9999999999),
                'description' => 'وصف للعيادة رقم '.($i+1),
                'department_id' => $departments[$i % $departments->count()]->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
