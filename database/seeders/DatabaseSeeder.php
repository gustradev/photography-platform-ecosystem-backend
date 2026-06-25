<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            RoleSeeder::class,
            AdminSeeder::class,
        ]);

        // Future seeders to be added:
        // EraBaliStudioSeeder::class,
        // PramaHotelSeeder::class,
        // PhotographerSeeder::class,
        // ClientSeeder::class,
    }
}
