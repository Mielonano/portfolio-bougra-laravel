<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * UserSeeder — Creates the portfolio owner account.
 *
 * Login after seeding:
 *   Email:    webessaouira6@gmail.com
 *   Password: password
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Mohammed Bougra',
            'email'    => 'webessaouira6@gmail.com',
            'password' => Hash::make('password'),
        ]);

        $this->command->info('✓ Portfolio owner account created.');
        $this->command->line('  Email: webessaouira6@gmail.com');
        $this->command->line('  Password: password');
    }
}
