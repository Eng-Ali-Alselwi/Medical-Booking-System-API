<?php

namespace Database\Factories;

use App\Models\BookingLog;
use App\Models\Booking;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookingLogFactory extends Factory
{
    /**
     * The name of the corresponding model.
     *
     * @var string
     */
    protected $model = BookingLog::class;

    /**
     * Define the model\"s default state.
     *
     * @return array
     */
    public function definition(): array
    {
        $booking = Booking::inRandomOrder()->first();

        return [
            "booking_id" => $booking ? $booking->id : Booking::factory()->create()->id,
            "user_id" => $booking ? $booking->doctor->user_id : \App\Models\User::factory()->create()->id,
            "action" => $this->faker->randomElement(["created", "updated", "canceled", "confirmed", "treated"]),
            "notes" => $this->faker->sentence,
            "created_at" => now(),
        ];
    }
}


