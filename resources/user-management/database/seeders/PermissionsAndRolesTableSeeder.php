<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Support\DcodeStarterKitPermissions;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionsAndRolesTableSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = collect(DcodeStarterKitPermissions::all())
            ->map(fn (string $name): Permission => Permission::query()->firstOrCreate([
                'name' => $name,
                'guard_name' => 'web',
            ]));

        $adminRole = Role::query()->firstOrCreate([
            'name' => Role::ADMIN,
            'guard_name' => 'web',
        ]);

        $adminRole->givePermissionTo($permissions);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
