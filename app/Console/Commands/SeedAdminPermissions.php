<?php

namespace App\Console\Commands;

use App\Http\Controllers\PermissionController;
use App\Models\RolePermission;
use Illuminate\Console\Command;

class SeedAdminPermissions extends Command
{
    protected $signature   = 'permissions:seed-admin';
    protected $description = 'Insert all permissions for Admin role into role_permissions table';

    public function handle(): void
    {
        $allPermissions = PermissionController::allPermissions();

        // Flatten to a single list
        $perms = [];
        foreach ($allPermissions as $module => $modulePerms) {
            foreach ($modulePerms as $perm) {
                $perms[] = $perm;
            }
        }

        // Delete existing Admin permissions and re-insert
        RolePermission::where('role', 'Admin')->delete();

        foreach ($perms as $perm) {
            RolePermission::create(['role' => 'Admin', 'permission' => $perm]);
        }

        $this->info('✅ Admin permissions seeded successfully! Total: ' . count($perms) . ' permissions.');
    }
}
