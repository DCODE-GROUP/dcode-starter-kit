<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::query()->firstOrCreate([
            'name' => Role::ADMIN,
            'guard_name' => 'web',
        ]);

        $admin = User::query()->firstOrCreate(
            ['email' => 'forge@dcodegroup.com'],
            [
                'first_name' => 'Dcode',
                'last_name' => 'Admin',
                'password' => Hash::make('Dcode123!!'),
                'active' => true,
                'email_verified_at' => now(),
            ],
        );

        $admin->forceFill(['active' => true])->save();
        $admin->syncRoles([$adminRole]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
