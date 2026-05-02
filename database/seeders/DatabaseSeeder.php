<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Run: php artisan db:seed
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,           // Creates the portfolio owner account
            SkillSeeder::class,          // Adds Mohammed's skills
            CertificationSeeder::class,  // Adds Mohammed's certifications
        ]);
    }
}
