<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/admin/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');


Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/teams', [AdminController::class, 'teams'])->name('admin.teams');
    Route::get('/teams/{id}', [AdminController::class, 'showTeam'])->name('admin.teams.show');
    Route::get('/teams/{id}/edit', [AdminController::class, 'editTeam'])->name('admin.teams.edit');
    Route::put('/teams/{id}/update', [AdminController::class, 'updateTeam'])->name('admin.teams.update');
    Route::delete('/teams/{id}', [AdminController::class, 'destroyTeam'])->name('admin.teams.destroy');
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
    Route::get('/budget', [AdminController::class, 'budget'])->name('admin.budget');
});