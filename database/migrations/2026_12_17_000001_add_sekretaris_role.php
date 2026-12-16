<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    public function up(): void
    {
        $role = Role::findOrCreate('sekretaris', 'web');
        foreach (['view_opd', 'view_sp2d', 'view_spj', 'view_reports', 'export_reports', 'view_schedule', 'view_review_guide'] as $name) {
            $role->givePermissionTo(Permission::findOrCreate($name, 'web'));
        }
    }

    public function down(): void
    {
        Role::where('name', 'sekretaris')->where('guard_name', 'web')->first()?->delete();
    }
};
