<?php

namespace App\Providers;

use App\Models\RolePermission;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // ---- Blade Directives ----

        // @canDo('meals.create') ... @endCanDo
        Blade::directive('canDo', function ($permission) {
            return "<?php if(auth()->check() && (auth()->user()->role === 'Admin' || \\App\\Models\\RolePermission::roleHas(auth()->user()->role, $permission))): ?>";
        });
        Blade::directive('endCanDo', function () {
            return "<?php endif; ?>";
        });

        // @cannotDo('meals.create') ... @endCannotDo
        Blade::directive('cannotDo', function ($permission) {
            return "<?php if(auth()->check() && auth()->user()->role !== 'Admin' && !\\App\\Models\\RolePermission::roleHas(auth()->user()->role, $permission)): ?>";
        });
        Blade::directive('endCannotDo', function () {
            return "<?php endif; ?>";
        });

        // ---- Share $userPermissions with ALL views ----
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $role  = Auth::user()->role;
                $perms = $role === 'Admin'
                    ? ['*']   // Admin gets wildcard — check with canUserDo()
                    : RolePermission::permissionsFor($role);

                $view->with('_userPermissions', $perms);
                $view->with('_userRole', $role);
            }
        });
    }
}
