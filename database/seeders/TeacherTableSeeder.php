<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Teacher; // Import the Teacher model
use Illuminate\Support\Facades\DB; 
use Illuminate\Support\Facades\Hash;

class TeacherTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'teacher',
            'email' => 'teacher@example.com',
            'password' => Hash::make('password'),
            'usertype' => 'Teacher',
        ]);

        $teacher = Teacher::factory()->create([
            'user_id' => $user->id,
            // Other attributes specific to Teachers
        ]);
    }
}