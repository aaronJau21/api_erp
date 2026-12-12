<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('returns a token for valid credentials', function () {
    User::factory()->create(['email' => 'ana@example.com', 'password' => 'secret-password']);

    $this->postJson('/api/auth/login', ['email' => 'ana@example.com', 'password' => 'secret-password'])
        ->assertOk()
        ->assertJsonStructure(['access_token', 'token_type', 'expires_in']);
});

it('rejects a wrong password', function () {
    User::factory()->create(['email' => 'ana@example.com', 'password' => 'secret-password']);

    $this->postJson('/api/auth/login', ['email' => 'ana@example.com', 'password' => 'wrong'])
        ->assertUnauthorized();
});

it('throttles login after 5 attempts per minute', function () {
    foreach (range(1, 5) as $attempt) {
        $this->postJson('/api/auth/login', ['email' => 'ana@example.com', 'password' => 'wrong']);
    }

    $this->postJson('/api/auth/login', ['email' => 'ana@example.com', 'password' => 'wrong'])
        ->assertTooManyRequests();
});
