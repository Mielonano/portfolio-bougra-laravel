<?php

namespace Database\Seeders;

use App\Models\Certification;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * CertificationSeeder — Seeds Mohammed Bougra's certifications.
 */
class CertificationSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'webessaouira6@gmail.com')->firstOrFail();

        $certifications = [
            [
                'title'          => 'Google Analytics Individual Qualification',
                'organization'   => 'Google',
                'year'           => 2023,
                'credential_url' => 'https://skillshop.credential.net/',
            ],
            [
                'title'          => 'Facebook Blueprint — Digital Marketing',
                'organization'   => 'Meta (Facebook)',
                'year'           => 2023,
                'credential_url' => 'https://www.facebook.com/business/learn/certification',
            ],
            [
                'title'          => 'Google Ads Search Certification',
                'organization'   => 'Google',
                'year'           => 2022,
                'credential_url' => 'https://skillshop.credential.net/',
            ],
            [
                'title'          => 'WordPress Essential Training',
                'organization'   => 'LinkedIn Learning',
                'year'           => 2022,
                'credential_url' => null,
            ],
            [
                'title'          => 'Affiliate Marketing Fundamentals',
                'organization'   => 'Udemy',
                'year'           => 2021,
                'credential_url' => 'https://www.udemy.com/certificate/',
            ],
            [
                'title'          => 'SEO Fundamentals',
                'organization'   => 'SEMrush Academy',
                'year'           => 2022,
                'credential_url' => 'https://www.semrush.com/academy/courses/seo-fundamentals-course/',
            ],
        ];

        foreach ($certifications as $cert) {
            Certification::create(array_merge($cert, ['user_id' => $user->id]));
        }

        $this->command->info('✓ ' . count($certifications) . ' certifications seeded.');
    }
}
