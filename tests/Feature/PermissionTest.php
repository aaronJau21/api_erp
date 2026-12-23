<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

dataset('rutas', [
    ['GET', 'users', 'usuarios.listar'],
    ['POST', 'users', 'usuarios.crear'],
    ['GET', 'users/999', 'usuarios.listar'],
    ['PUT', 'users/999', 'usuarios.editar'],
    ['DELETE', 'users/999', 'usuarios.eliminar'],
    ['GET', 'role', 'roles.listar'],
    ['GET', 'role', 'usuarios.crear'],
    ['GET', 'role', 'usuarios.editar'],
    ['POST', 'role', 'roles.crear'],
    ['GET', 'role/999', 'roles.listar'],
    ['PUT', 'role/999', 'roles.editar'],
    ['DELETE', 'role/999', 'roles.eliminar'],
]);

it('rejects requests without a session', function (string $method, string $path) {
    $this->json($method, "/api/administracion/{$path}")->assertUnauthorized();
})->with('rutas');

it('rejects users without the permission', function (string $method, string $path) {
    loginWith('productos.listar');

    $this->json($method, "/api/administracion/{$path}")->assertForbidden();
})->with('rutas');

it('lets users with the permission through', function (string $method, string $path, string $permission) {
    loginWith($permission);

    // 200, 404 o 422: cualquiera indica que pasó el control de permisos
    expect($this->json($method, "/api/administracion/{$path}")->status())->toBeIn([200, 404, 422]);
})->with('rutas');

it('returns the permissions of the user in me', function () {
    loginWith('usuarios.listar', 'roles.listar');

    $this->postJson('/api/auth/me')->assertOk()
        ->assertJsonPath('permissions', ['usuarios.listar', 'roles.listar'])
        ->assertJsonMissingPath('password');
});

it('returns no permissions for a user without role', function () {
    $this->actingAs(User::factory()->create(), 'api');

    $this->postJson('/api/auth/me')->assertOk()->assertJsonPath('permissions', []);
});
