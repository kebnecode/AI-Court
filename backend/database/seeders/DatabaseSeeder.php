<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        \App\Models\User::create([
            'name' => 'Admin User',
            'email' => 'admin@aicourt.ng',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
            'subscription_tier' => 'enterprise',
            'phone' => '+234-800-000-0000',
            'is_active' => true,
        ]);

        // Create sample judge
        \App\Models\User::create([
            'name' => 'Hon. Justice Adeyemi',
            'email' => 'judge@aicourt.ng',
            'password' => bcrypt('judge123'),
            'role' => 'judge',
            'subscription_tier' => 'pro',
            'phone' => '+234-800-111-1111',
            'is_active' => true,
        ]);

        // Create sample lawyer
        \App\Models\User::create([
            'name' => 'Barrister Okonkwo',
            'email' => 'lawyer@aicourt.ng',
            'password' => bcrypt('lawyer123'),
            'role' => 'lawyer',
            'subscription_tier' => 'basic',
            'phone' => '+234-800-222-2222',
            'bar_number' => 'NBA/2015/12345',
            'is_active' => true,
        ]);

        $this->call([
            CourtSeeder::class,
            PrecedentSeeder::class,
        ]);
    }
}
