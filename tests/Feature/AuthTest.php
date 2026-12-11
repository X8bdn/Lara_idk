<?php

use App\Models\User;

test('a visitor can register and is logged in afterwards', function () {
    $response = $this->post('/register', [
        'name' => 'Jane',
        'email' => 'jane@example.com',
        'password' => 'secret-password',
        'password_confirmation' => 'secret-password',
    ]);

    $response->assertRedirect('/notes');
    $this->assertAuthenticated();
    $this->assertDatabaseHas('users', ['email' => 'jane@example.com']);
});

test('registration validates its input', function () {
    $this->post('/register', [
        'name' => '',
        'email' => 'not-an-email',
        'password' => 'short',
        'password_confirmation' => 'different',
    ])->assertSessionHasErrors(['name', 'email', 'password']);

    $this->assertGuest();
});

test('a user can log in with correct credentials', function () {
    $user = User::factory()->create(['email' => 'jane@example.com']);

    $this->post('/login', ['email' => 'jane@example.com', 'password' => 'password'])
        ->assertRedirect('/notes');

    $this->assertAuthenticatedAs($user);
});

test('login with wrong credentials shows a generic error', function () {
    User::factory()->create(['email' => 'jane@example.com']);

    $this->post('/login', ['email' => 'jane@example.com', 'password' => 'wrong'])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('a user can log out', function () {
    $this->actingAs(User::factory()->create())
        ->delete('/logout')
        ->assertRedirect('/');

    $this->assertGuest();
});

test('guests are sent to the login page', function () {
    $this->get('/notes')->assertRedirect('/login');
});

test('logged-in users cannot open the login and register pages', function () {
    $this->actingAs(User::factory()->create());

    $this->get('/login')->assertRedirect();
    $this->get('/register')->assertRedirect();
});
