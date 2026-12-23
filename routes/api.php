<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\UserAccessController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login'])->middleware(['throttle:5,1']);
    Route::post('register', [AuthController::class, 'register']);
    Route::post('refresh', [AuthController::class, 'refresh']);

    Route::middleware('auth:api')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('me', [AuthController::class, 'me']);
    });
});

Route::prefix('administracion')->middleware('auth:api')->group(function () {
    // Roles
    Route::post('role', [RolePermissionController::class, 'store']);
    Route::get('role', [RolePermissionController::class, 'index']);
    Route::get('role/{id}', [RolePermissionController::class, 'show']);
    Route::put('role/{id}', [RolePermissionController::class, 'update']);
    Route::delete('role/{id}', [RolePermissionController::class, 'destroy']);

    // Permisos
    Route::get('permisos', [RolePermissionController::class, 'index_permissions']);

    // Users
    Route::get('users', [UserAccessController::class, 'index']);
    Route::post('users', [UserAccessController::class, 'store']);
    Route::get('users/{id}', [UserAccessController::class, 'show']);
    Route::put('users/{id}', [UserAccessController::class, 'update']);
    Route::delete('users/{id}', [UserAccessController::class, 'destroy']);
});
