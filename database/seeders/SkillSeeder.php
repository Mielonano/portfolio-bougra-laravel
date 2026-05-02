<?php

namespace Database\Seeders;

use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * SkillSeeder — Seeds Mohammed Bougra's skills.
 * Names are stored lowercase per the normalization rule.
 */
class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'webessaouira6@gmail.com')->firstOrFail();

        $skills = [
            // Core web & e-commerce
            ['name' => 'wordpress',          'level' => 4],
            ['name' => 'woocommerce',         'level' => 4],
            ['name' => 'html/css',            'level' => 3],
            ['name' => 'php basics',          'level' => 2],
            ['name' => 'javascript basics',   'level' => 2],

            // E-commerce & marketing
            ['name' => 'digital marketing',   'level' => 3],
            ['name' => 'affiliate marketing', 'level' => 4],
            ['name' => 'seo optimization',    'level' => 3],
            ['name' => 'facebook ads',        'level' => 3],
            ['name' => 'google ads',          'level' => 2],

            // Tools & platforms
            ['name' => 'shopify',             'level' => 2],
            ['name' => 'google analytics',    'level' => 3],
            ['name' => 'elementor',           'level' => 4],
            ['name' => 'canva',               'level' => 3],
        ];

        foreach ($skills as $skill) {
            Skill::create([
                'user_id' => $user->id,
                'name'    => $skill['name'],
                'level'   => $skill['level'],
            ]);
        }

        $this->command->info('✓ ' . count($skills) . ' skills seeded.');
    }
}
