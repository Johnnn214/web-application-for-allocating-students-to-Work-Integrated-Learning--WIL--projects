<?php

namespace Database\Factories;
use App\Models\IndustryPartner;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence,
            'description' => $this->faker->paragraph,
            'team_size' => $this->faker->numberBetween(3, 6),
            'trimester' => $this->faker->numberBetween(1, 3),
            'year' => $this->faker->numberBetween(2020, 2023),
            'industry_partner_id' => IndustryPartner::factory(),
        ];
    }
}
