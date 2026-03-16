<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TeamController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Admin\AdminController;


Route::post('/signup', [AuthController::class, 'signUp']);
Route::post('/signin', [AuthController::class, 'signIn']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);
Route::post('/create-admin', [AdminController::class, 'apiCreateAdmin']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/change-password', [AuthController::class, 'changePassword']);
    Route::post('/edit-profile', [AuthController::class, 'editProfile']);
    Route::post('/get-profile', [AuthController::class, 'getProfile']);
    Route::post('/create-team', [TeamController::class, 'createTeam']);
    Route::post('/join-team', [TeamController::class, 'joinTeam']);
    Route::post('/team-details', [TeamController::class, 'getTeamDetails']);
    Route::post('/my-teams', [TeamController::class, 'myTeams']);
    Route::post('/home-data', [DashboardController::class, 'getHomeData']);
    Route::post('/get-tasks', [DashboardController::class, 'getTasks']);
    Route::post('/add-phase', [DashboardController::class, 'addPhase']);
    Route::post('/add-task', [DashboardController::class, 'addTask']);
    Route::post('/update-task-status', [DashboardController::class, 'updateTaskStatus']);
    Route::post('/delete-task', [DashboardController::class, 'deleteTask']);
    Route::post('/update-budget', [DashboardController::class, 'updateBudget']);
    Route::post('/update-phase-progress', [AdminController::class, 'apiUpdatePhaseProgress']);
});

