<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

function userPayload(array $overrides = []): array
{
    return [
        'name' => 'Juan',
        'surname' => 'Pérez',
        'email' => 'juan@correo.com',
        'phone' => '987654321',
        'type_document' => 'dni',
        'n_document' => '12345678',
        'address' => 'Av. Arequipa 123',
        'avatar' => '',
        'gender' => 'M',
        'password' => '123456789',
        'role' => 'Vendedor',
        ...$overrides,
    ];
}

beforeEach(function () {
    loginWith('usuarios.crear');
    Role::create(['name' => 'Vendedor', 'guard_name' => 'api']);
});

it('creates a user with its role', function () {
    $this->postJson('/api/administracion/users', userPayload())->assertOk();

    expect(User::firstWhere('email', 'juan@correo.com')->hasRole('Vendedor'))->toBeTrue();
});

it('rejects an unknown role', function () {
    $this->postJson('/api/administracion/users', userPayload(['role' => 'Nadie']))
        ->assertUnprocessable()->assertJsonValidationErrors('role');
});

it('rejects a repeated email', function () {
    User::factory()->create(['email' => 'juan@correo.com']);

    $this->postJson('/api/administracion/users', userPayload())
        ->assertUnprocessable()->assertJsonValidationErrors('email');
});

it('lists as many roles as per_page asks for', function () {
    foreach (range(1, 14) as $i) {
        Role::create(['name' => "Rol {$i}", 'guard_name' => 'api']);
    }

    $this->getJson('/api/administracion/role')->assertJsonCount(10, 'roles');
    $this->getJson('/api/administracion/role?per_page=100')->assertJsonCount(15, 'roles');
});
