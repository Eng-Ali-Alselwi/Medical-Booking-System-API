<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\User;
use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

class BookingFactory extends Factory
{
    /**
     * The name of the corresponding model.
     *
     * @var string
     */
    protected $model = Booking::class;

    /**
     * Define the model\"s default state.
     *
     * @return array
     */
    public function definition(): array
    {
        $patient = User::where(\"role\", \"patient\")->inRandomOrder()->first();
        $doctor = Doctor::inRandomOrder()->first();

        return [
            \"patient_id\" => $patient ? $patient->id : User::factory()->create([\"role\" => \"patient\"])->id,
            \"doctor_id\" => $doctor ? $doctor->id : Doctor::factory()->create()->id,
            \"booking_date\" => $this->faker->dateTimeBetween(\"-1 month\", \"+3 months\")->format(\"Y-m-d\"),
            \"booking_time\" => $this->faker->time(\"H:i:s\"),
            \"status\" => $this->faker->randomElement([\"pending\", \"confirmed\", \"treated\", \"canceled\"]),
            \"payment_type\" => $this->faker->randomElement([\"cash\", \"online\"]),
            \"notes\" => $this->faker->sentence,
        ];
    }
}


