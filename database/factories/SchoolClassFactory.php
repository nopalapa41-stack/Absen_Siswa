<?php

namespace Database\Factories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class SchoolClassFactory extends Factory
{
    public function definition(): array
    {
        return [
            'class_code' => strtoupper(fake()->unique()->bothify('? ??? #')),
            'department_id' => Department::factory(),
            'grade_level' => fake()->randomElement([10, 11, 12]),
        ];
    }
}
