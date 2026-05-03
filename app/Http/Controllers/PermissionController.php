<?php

namespace App\Http\Controllers;

use App\Models\RolePermission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    /**
     * All available system permissions, grouped by module.
     */
    public static function allPermissions(): array
    {
        return [
            'Meal Tracker'    => ['meals.view', 'meals.create', 'meals.edit', 'meals.delete'],
            'Bazar Tracker'   => ['bazars.view', 'bazars.create', 'bazars.edit', 'bazars.delete'],
            'Deposit Tracker' => ['deposits.view', 'deposits.create', 'deposits.edit', 'deposits.delete'],
            'Bills Tracker'   => ['bills.view', 'bills.create', 'bills.edit', 'bills.delete'],
            'Daily Menu'      => ['menus.view', 'menus.create', 'menus.edit', 'menus.delete'],
            'Month Summary'   => ['summary.view'],
            'User Management' => ['users.view', 'users.create', 'users.edit', 'users.delete'],
            'Permissions'     => ['permissions.manage'],
        ];
    }

    public function index()
    {
        $roles       = ['Admin', 'Manager', 'Member'];
        $permissions = self::allPermissions();

        // Fetch current permissions grouped by role
        $rolePerms = [];
        foreach ($roles as $role) {
            $rolePerms[$role] = RolePermission::permissionsFor($role);
        }

        return view('backend.permissions.index', compact('roles', 'permissions', 'rolePerms'));
    }

    public function update(Request $request)
    {
        $roles = ['Admin', 'Manager', 'Member'];

        foreach ($roles as $role) {
            // Delete all existing permissions for this role
            RolePermission::where('role', $role)->delete();

            // Insert newly checked ones
            $submitted = $request->input("permissions.$role", []);
            foreach ($submitted as $perm) {
                RolePermission::create(['role' => $role, 'permission' => $perm]);
            }
        }

        return redirect()->back()->with('success', 'Permissions updated successfully!');
    }
}
