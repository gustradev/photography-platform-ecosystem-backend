<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $superadmin = User::create([
            'name' => 'Era Bali Admin',
            'full_name' => 'Era Bali Admin',
            'email' => 'admin@erabali.com',
            'password' => bcrypt('password'),
            'whatsapp_number' => '+6281234567890',
            'whatsapp_verified' => true,
            'status' => 'active',
            'uuid' => Str::uuid(),
        ])->assignRole('superadmin');

        $admin1 = User::create([
            'name' => 'Admin One',
            'full_name' => 'Admin One',
            'email' => 'admin1@erabali.com',
            'password' => bcrypt('password'),
            'whatsapp_number' => '+6281234567891',
            'whatsapp_verified' => true,
            'status' => 'active',
            'uuid' => Str::uuid(),
        ])->assignRole('admin');

        $admin2 = User::create([
            'name' => 'Admin Two',
            'full_name' => 'Admin Two',
            'email' => 'admin2@erabali.com',
            'password' => bcrypt('password'),
            'whatsapp_number' => '+6281234567892',
            'whatsapp_verified' => true,
            'status' => 'active',
            'uuid' => Str::uuid(),
        ])->assignRole('admin');
    }
}
