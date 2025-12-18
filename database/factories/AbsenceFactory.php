<?php

namespace Database\Factories;

use App\Models\Absence;
use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

class AbsenceFactory extends Factory
{
    /**
     * The name of the corresponding model.
     *
     * @var string
     */
    protected $model = Absence::class;

    /**
     * Define the model\"s default state.
     *
     * @return array
     */
    public function definition(): array
    {
        $doctor = Doctor::inRandomOrder()->first();

        return [
            \"doctor_id\" => $doctor ? $doctor->id : Doctor::factory()->create()->id,
            \"start_date\" => $this->faker->dateTimeBetween(\"-1 month\", \"+3 months\")->format(\"Y-m-d\"),
            \"end_date\" => $this->faker->dateTimeBetween(\"-1 month\", \"+3 months\")->format(\"Y-m-d\"),
            \"reason\" => $this->faker->sentence,
        ];
    }
}


