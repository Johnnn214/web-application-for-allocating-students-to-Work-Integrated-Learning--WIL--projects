<?php

namespace Database\Factories;
use App\Models\ProjectApplication;
use App\Models\Project;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProjectApplication>
 */
class ProjectApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'student_id' => Student::factory(),
            'justification' => $this->faker->paragraph,
        ];
    }
}
