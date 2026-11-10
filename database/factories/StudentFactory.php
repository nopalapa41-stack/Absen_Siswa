<?php

namespace Database\Factories;

use App\Models\SchoolClass;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    protected static int $nisSequence = 10112;

    public function definition(): array
    {
        return [
            'nis' => (string) self::$nisSequence++,
            'name' => fake()->name(),
            'school_class_id' => SchoolClass::factory(),
            'status' => fake()->randomElement(['active', 'active', 'active', 'inactive']),
        ];
    }
}
