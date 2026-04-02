<?php

namespace Database\Factories;

use App\Models\Filiere;
use Illuminate\Database\Eloquent\Factories\Factory;

class FiliereFactory extends Factory
{
    protected $model = Filiere::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'Développement Digital',
                'Réseaux Informatiques',
                'Gestion des Entreprises',
                'Génie Civil',
                'Informatique',
            ]),
            'description' => fake()->sentence(),
        ];
    }
}
