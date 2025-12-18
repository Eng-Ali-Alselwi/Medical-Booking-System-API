<?php

namespace Database\Factories;

use App\Models\Clinic;
use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClinicFactory extends Factory
{
    /**
     * The name of the corresponding model.
     *
     * @var string
     */
    protected $model = Clinic::class;

    /**
     * Define the model\"s default state.
     *
     * @return array
     */
    public function definition(): array
    {
        $doctor = Doctor::inRandomOrder()->first();

        return [
            'doctor_id' => $doctor ? $doctor->id : Doctor::factory()->create()->id,
            "name" => $this->faker->company . " Clinic",


            "address" => $this->faker->address,
            "phone" => $this->faker->phoneNumber,
            "logo" => "/uploads/clinics/" . $this->faker->uuid . ".png",
        ];
    }
}


