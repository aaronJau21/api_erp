<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('registers a user and returns a token', function () {
    $response = $this->postJson('/api/auth/register', [
        'name' => 'Ana',
        'email' => 'ana@example.com',
        'password' => 'secret-password',
    ]);

    $response->assertCreated()->assertJsonStructure(['access_token', 'token_type', 'expires_in']);

    $user = User::where('email', 'ana@example.com')->firstOrFail();
    expect(Hash::check('secret-password', $user->password))->toBeTrue();

    $this->withToken($response->json('access_token'))
        ->postJson('/api/auth/me')
        ->assertOk()
        ->assertJsonPath('email', 'ana@example.com');
});

it('rejects a duplicated email', function () {
    User::factory()->create(['email' => 'ana@example.com']);

    $this->postJson('/api/auth/register', [
        'name' => 'Ana',
        'email' => 'ana@example.com',
        'password' => 'secret-password',
    ])->assertUnprocessable()->assertJsonValidationErrors('email');
});
