<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Tenant;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
        ['email' => 'admin@admin.com'],
        [
            'name' => 'Super Admin',
            'password' => Hash::make('password'),
        ]
        );

        Tenant::firstOrCreate(
        ['subdomain' => 'blog'],
        [
            'name' => 'Main Blog',
            'domain' => 'blog.localhost',
            'status' => 'active'
        ]
        );
    }
}