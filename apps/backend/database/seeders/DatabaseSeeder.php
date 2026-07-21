<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['username' => config('app.admin_username', 'admin')],
            [
                'name' => config('app.admin_name', 'Administrator'),
                'email' => config('app.admin_email', 'admin@seniors-association.org'),
                'password' => Hash::make(config('app.admin_password', 'admin123')),
                'role' => 'admin',
            ],
        );

        $this->call(SettingsSeeder::class);
    }
}
