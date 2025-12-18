<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    public function run()
    {
        $departments = [
            [
                'name' => 'طب القلب',
                'description' => 'قسم متخصص في أمراض القلب والشرايين.',
                'image' => 'departments/cardiology.png',
            ],
            [
                'name' => 'طب العيون',
                'description' => 'قسم متخصص في أمراض وجراحة العيون.',
                'image' => 'departments/ophthalmology.png',
            ],
            [
                'name' => 'طب الأطفال',
                'description' => 'قسم يهتم بصحة الأطفال ونموهم.',
                'image' => 'departments/pediatrics.png',
            ],
            [
                'name' => 'طب العظام',
                'description' => 'قسم لجراحة العظام والمفاصل.',
                'image' => 'departments/orthopedics.png',
            ],
            [
                'name' => 'طب الجلدية',
                'description' => 'قسم لأمراض الجلد والشعر.',
                'image' => 'departments/dermatology.png',
            ],
        ];
        foreach ($departments as $dep) {
            Department::create($dep);
        }
    }
}