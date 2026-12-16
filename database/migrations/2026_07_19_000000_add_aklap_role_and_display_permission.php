<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $perm = Permission::firstOrCreate([
            'name' => 'view_aklap_display',
            'guard_name' => 'web',
        ]);

        $aklap = Role::firstOrCreate([
            'name' => 'aklap',
            'guard_name' => 'web',
        ]);
        $aklap->givePermissionTo($perm);

        if ($admin = Role::where('name', 'admin')->first()) {
            $admin->givePermissionTo($perm);
        }
        if ($inspektur = Role::where('name', 'inspektur')->first()) {
            $inspektur->givePermissionTo($perm);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        Permission::where('name', 'view_aklap_display')->delete();
        Role::where('name', 'aklap')->delete();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
