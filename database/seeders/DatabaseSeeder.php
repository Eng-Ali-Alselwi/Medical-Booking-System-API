<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application\'s database.
     */
    public function run(): void
    {
        $this->call([
            DepartmentSeeder::class,
            DoctorSeeder::class,
            ClinicSeeder::class,
            UserSeeder::class,
            BookingSeeder::class,
            AbsenceSeeder::class,
            JoinRequestSeeder::class,
            EstimationSeeder::class,
            WorkTimeSeeder::class,
            SecretarySeeder::class,
            AdminSeeder::class,
        ]);
    }
}


