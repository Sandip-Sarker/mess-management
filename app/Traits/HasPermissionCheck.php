<?php

namespace App\Traits;

use App\Models\RolePermission;
use Illuminate\Support\Facades\Auth;

trait HasPermissionCheck
{
    protected function userCan(string $permission): bool
    {
        $user = Auth::user();
        return $user && ($user->role === 'Admin' || RolePermission::roleHas($user->role, $permission));
    }

    protected function actionButtons(array $buttons): string
    {
        $html = '<div class="d-flex gap-1">';
        foreach ($buttons as $btn) {
            $permitted = $btn['permitted'] ?? true;
            $icon = $btn['icon'];
            $class = $btn['class']; // view | edit | delete
            $attrs = $btn['attrs'] ?? '';

            if ($permitted) {
                $html .= "<a class=\"btn-action {$class}\" {$attrs} title=\"{$class}\"><i class=\"mdi {$icon}\"></i></a>";
            } else {
                $html .= "<button class=\"btn-action {$class}\" disabled title=\"No permission\" style=\"opacity:.35;cursor:not-allowed;\"><i class=\"mdi {$icon}\"></i></button>";
            }
        }
        $html .= '</div>';
        return $html;
    }
}
