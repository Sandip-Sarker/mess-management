<?php

namespace Database\Seeders;

use App\Http\Controllers\PermissionController;
use App\Models\RolePermission;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $allPermissions = PermissionController::allPermissions();

        $perms = [];
        foreach ($allPermissions as $modulePerms) {
            foreach ($modulePerms as $perm) {
                $perms[] = $perm;
            }
        }

        // Admin gets all permissions by default
        RolePermission::where('role', 'Admin')->delete();
        foreach ($perms as $perm) {
            RolePermission::create(['role' => 'Admin', 'permission' => $perm]);
        }
    }
}
