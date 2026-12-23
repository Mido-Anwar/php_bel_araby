<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);

        $user = User::firstOrCreate(
            ['email' => config('admin.email')],
            [
                'name' => 'ahmed anwar',
                'password' => Hash::make(config('admin.password')),
                'email_verified_at' => now(),
            ]
        );

        $user->assignRole('super-admin');
    }
}
