<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('migrate', function(){
    $output = shell_exec('cd ' . base_path() . ' && php artisan migrate:fresh --seed --force 2>&1');
    return '<pre>' . $output . '</pre>';
});

Route::get('optimize-clear', function(){
    $output = shell_exec('cd ' . base_path() . ' && php artisan optimize:clear 2>&1');
    return '<pre>' . $output . '</pre>';
});

Route::get('storage-link', function(){
    $output = shell_exec('cd ' . base_path() . ' && php artisan storage:link 2>&1');
    return '<pre>' . $output . '</pre>';
});

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Mess Management Routes
    Route::resource('users', \App\Http\Controllers\UserController::class);
    Route::resource('meals', \App\Http\Controllers\MealController::class);
    Route::resource('bazars', \App\Http\Controllers\BazarController::class);
    Route::resource('bills', \App\Http\Controllers\BillController::class);
    Route::resource('deposits', \App\Http\Controllers\DepositController::class);
    Route::resource('menus', \App\Http\Controllers\MenuController::class);
    Route::get('summary', [\App\Http\Controllers\SummaryController::class, 'index'])->name('summary.index');
    Route::get('permissions', [\App\Http\Controllers\PermissionController::class, 'index'])->name('permissions.index');
    Route::post('permissions', [\App\Http\Controllers\PermissionController::class, 'update'])->name('permissions.update');
});

require __DIR__.'/auth.php';
