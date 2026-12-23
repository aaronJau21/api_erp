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
    Route::post('role', [RolePermissionController::class, 'store'])->can('roles.crear');
    // También lo usa el select de rol al crear o editar usuarios
    Route::get('role', [RolePermissionController::class, 'index'])
        ->middleware('permission:roles.listar|usuarios.crear|usuarios.editar');
    Route::get('role/{id}', [RolePermissionController::class, 'show'])->can('roles.listar');
    Route::put('role/{id}', [RolePermissionController::class, 'update'])->can('roles.editar');
    Route::delete('role/{id}', [RolePermissionController::class, 'destroy'])->can('roles.eliminar');

    // Permisos
    Route::get('permisos', [RolePermissionController::class, 'index_permissions']);

    // Users
    Route::get('users', [UserAccessController::class, 'index'])->can('usuarios.listar');
    Route::post('users', [UserAccessController::class, 'store'])->can('usuarios.crear');
    Route::get('users/{id}', [UserAccessController::class, 'show'])->can('usuarios.listar');
    Route::put('users/{id}', [UserAccessController::class, 'update'])->can('usuarios.editar');
    Route::delete('users/{id}', [UserAccessController::class, 'destroy'])->can('usuarios.eliminar');
});
