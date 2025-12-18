<?php

namespace Database\Factories;

use App\Models\Doctor;
use App\Models\User;
use App\Models\Department;
use App\Models\Clinic;
use Illuminate\Database\Eloquent\Factories\Factory;

class DoctorFactory extends Factory
{
    /**
     * The name of the corresponding model.
     *
     * @var string
     */
    protected $model = Doctor::class;

    /**
     * Define the model\'s default state.
     *
     * @return array
     */
    public function definition(): array
    {
        $user = User::factory()->create(["role" => "doctor"]);
        $department = Department::inRandomOrder()->first();
        $clinic = Clinic::inRandomOrder()->first();

        return [
            "user_id" => $user->id,
            "department_id" => $department ? $department->id : Department::factory()->create()->id,
            "clinic_id" => $clinic ? $clinic->id : Clinic::factory()->create()->id,
            "specialization" => $this->faker->jobTitle,
            "description" => $this->faker->paragraph,
            "phone" => $this->faker->phoneNumber,
            "address" => $this->faker->address,
            "profile_image" => "/uploads/doctors/" . $this->faker->uuid . ".png",
            "status" => $this->faker->randomElement(["pending", "approved", "rejected"]),
        ];
    }
}


