<?php

namespace Database\Factories;

use App\Enums\UniversityType;
use App\Models\University;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<University> */
class UniversityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->lastName().' Üniversitesi',
            'type' => UniversityType::State,
            'city' => fake()->randomElement(['İstanbul', 'Ankara', 'Erzurum', 'Kütahya']),
            'languages' => ['tr'],
        ];
    }

    public function private(): static
    {
        return $this->state(['type' => UniversityType::Private]);
    }
}
