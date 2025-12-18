<?php

namespace Database\Factories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class DepartmentFactory extends Factory
{
    /**
     * The name of the corresponding model.
     *
     * @var string
     */
    protected $model = Department::class;

    /**
     * Define the model\"s default state.
     *
     * @return array
     */
    public function definition(): array
    {
        return [
            \"name\" => $this->faker->unique()->word . \" Department\",


            "description" => $this->faker->sentence,
        ];
    }
}


