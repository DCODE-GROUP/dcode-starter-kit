<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

// Dcode Starter Kit database seeder
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PermissionsAndRolesTableSeeder::class,
            UsersTableSeeder::class,
        ]);
    }
}
