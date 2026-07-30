<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Plan::create([
            'name' => 'Free',
            'price' => 0,
            'resume_limit' => 3
        ]);

        Plan::create([
            'name' => 'Starter',
            'price' => 299,
            'resume_limit' => 20
        ]);

        Plan::create([
            'name' => 'Premium',
            'price' => 999,
            'resume_limit' => -1
        ]);
    }
}
