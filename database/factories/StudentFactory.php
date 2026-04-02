<?php

namespace Database\Factories;

use App\Models\Filiere;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'birth_date' => fake()->date(),
            'gender' => fake()->randomElement(['male', 'female']),
            'city' => fake()->city(),
            'address' => fake()->address(),
            'photo' => fake()->imageUrl(640, 480, 'people'),
        ];
    }
}
