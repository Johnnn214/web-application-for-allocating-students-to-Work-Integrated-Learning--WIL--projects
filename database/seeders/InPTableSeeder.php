<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\IndustryPartner;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class InPTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 7; $i++) {
            $user = User::factory()->create([
                'name' => 'Industry Partner ' . $i,
                'email' => 'partner' . $i . '@example.com',
                'password' => Hash::make('password'),
                'usertype' => 'Industry Partner',
            ]);

            // Create the corresponding IndustryPartner model
            $industryPartner = IndustryPartner::factory()->create([
                'user_id' => $user->id,
                // Other attributes specific to Industry Partners
            ]);

            // Create projects for the industry partner
            Project::factory()->count(3)->create([
                'industry_partner_id' => $industryPartner->id,
                // Other project attributes
            ]);
        }
    }
}