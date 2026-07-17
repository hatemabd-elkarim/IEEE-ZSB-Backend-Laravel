<?php

use App\Models\User;

it('register a user', function() {
    visit('/register')
    ->fill('name', 'john doe')
    ->fill('email', 'john@example.com')
    ->fill('password', 'password')
    ->press('@register-button')
    ->assertPathIs('/ideas');

    expect(User::count())->toBe(1);
    expect(User::where('email', 'john@example.com')->exists())->toBe(true);
    $this->assertAuthenticated();
});