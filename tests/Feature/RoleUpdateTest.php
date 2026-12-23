<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    loginWith('roles.editar');
    Permission::create(['name' => 'ver_ventas', 'guard_name' => 'api']);
    Permission::create(['name' => 'crear_ventas', 'guard_name' => 'api']);
});

it('updates a role keeping its own name and syncs its permissions', function () {
    $role = Role::create(['name' => 'Vendedor', 'guard_name' => 'api']);
    $role->givePermissionTo('ver_ventas');

    $this->putJson("/api/administracion/role/{$role->id}", [
        'name' => 'Vendedor',
        'permissions' => ['crear_ventas'],
    ])->assertOk()->assertJsonPath('role.permission_pluck', ['crear_ventas']);

    $role->refresh();
    expect($role->permissions->pluck('name')->all())->toBe(['crear_ventas'])
        ->and($role->guard_name)->toBe('api');
});

it('rejects a name already used by another role', function () {
    Role::create(['name' => 'Admin', 'guard_name' => 'api']);
    $role = Role::create(['name' => 'Vendedor', 'guard_name' => 'api']);

    $this->putJson("/api/administracion/role/{$role->id}", [
        'name' => 'Admin',
        'permissions' => ['ver_ventas'],
    ])->assertUnprocessable()->assertJsonValidationErrors('name');
});

it('returns 404 for a missing role', function () {
    $this->putJson('/api/administracion/role/999', [
        'name' => 'Nuevo',
        'permissions' => ['ver_ventas'],
    ])->assertNotFound();
});
