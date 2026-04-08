<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole  = Role::where('name', 'admin')->first();
        $editorRole = Role::where('name', 'editor')->first();

        // Create 1 admin user
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Admin User',
                'password' => Hash::make('password'),
                'role_id'  => $adminRole?->id,
            ]
        );

        // Create 5 random editor users
        for ($i = 1; $i <= 5; $i++) {
            User::firstOrCreate(
                ['email' => "user{$i}@example.com"],
                [
                    'name'     => 'User ' . Str::ucfirst(Str::random(5)),
                    'password' => Hash::make('password'),
                    'role_id'  => $editorRole?->id,
                ]
            );
        }
    }
}