<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RolePermission extends Model
{
    protected $fillable = ['role', 'permission'];

    /**
     * Check if a given role has a specific permission.
     */
    public static function roleHas(string $role, string $permission): bool
    {
        return static::where('role', $role)->where('permission', $permission)->exists();
    }

    /**
     * Get all permissions for a role as an array.
     */
    public static function permissionsFor(string $role): array
    {
        return static::where('role', $role)->pluck('permission')->toArray();
    }
}
