<?php

namespace Database\Factories;

use App\Models\Experience;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExperienceFactory extends Factory
{
    protected $model = Experience::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3), // misal "Marketing Division"
            'duration' => $this->faker->date('M Y') . " - " . $this->faker->date('M Y'),
            'organization' => $this->faker->company(), // contoh "Google Developer Group"
            'alignment' => $this->faker->randomElement(['left', 'right']),
        ];
    }
}
