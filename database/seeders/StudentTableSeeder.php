<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Student;
use App\Models\Project;
use App\Models\ProjectApplication;
use Illuminate\Support\Facades\Hash;

class StudentTableSeeder extends Seeder
{
    public function run()
    {
        for ($i = 1; $i <= 30; $i++) {
            $user = User::factory()->create([
                'name' => 'Student ' . $i,
                'email' => 'student' . $i . '@example.com',
                'password' => Hash::make('password'),
                'usertype' => 'Student',
            ]);

            $student = Student::factory()->create([
                'user_id' => $user->id,
                // Other attributes specific to Students
            ]);

            $this->createProjectApplications($student);

        }
    }

    private function createProjectApplications(Student $student)
    {
        $projectCount = rand(1, 3);
        $projects = Project::inRandomOrder()->limit($projectCount)->get();

        foreach ($projects as $project) {
            ProjectApplication::factory()->create([
                'student_id' => $student->id,
                'project_id' => $project->id,
                'justification' => 'I want to work on this project because...',
            ]);
        }
    }
}