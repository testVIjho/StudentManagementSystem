<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "name"=>fake()->name(),
            "age"=>fake()->numberBetween(22,46),
            "email"=>fake()->unique()->safeEmail(),
            "marks"=>fake()->numberBetween(0,100),
            "course_id"=>Course::inRandomOrder()->value('id'),
        ];
    }
}
