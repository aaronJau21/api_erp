<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;

uses(RefreshDatabase::class);

it('refreshes an expired token within the refresh window', function () {
    $token = Auth::login(User::factory()->create());

    Auth::forgetGuards(); // que no reuse el usuario del login
    $this->travel(2)->hours(); // JWT_TTL = 60 min: el token ya venció
    $this->withToken($token)->postJson('/api/auth/me')->assertUnauthorized();
    Auth::forgetGuards();

    $this->withToken($token)->postJson('/api/auth/refresh')
        ->assertOk()
        ->assertJsonStructure(['access_token', 'token_type', 'expires_in']);
});

it('rejects refresh without a token', function () {
    $this->postJson('/api/auth/refresh')->assertUnauthorized();
});

it('rejects a token that was already refreshed', function () {
    $token = Auth::login(User::factory()->create());
    $this->withToken($token)->postJson('/api/auth/refresh')->assertOk();

    Auth::forgetGuards();
    $this->withToken($token)->postJson('/api/auth/refresh')->assertUnauthorized();
});
