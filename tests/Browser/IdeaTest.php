<?php

use App\Models\User;

it('shows all ideas', function () {

    $this->actingAs($user = User::factory()->create());

    $user->ideas()->create([
        'description' => 'build a thing',
    ]);

    visit('/ideas')->assertSee('build a thing');
});

it('shows a single idea', function () {
    $this->actingAs($user = User::factory()->create());

    $idea = $user->ideas()->create([
        'description' => 'build a thing',
    ]);

    visit('/ideas/' . $idea->id)->assertSee('build a thing');
});


it('shows an edit form to update an idea', function () {
    $this->actingAs($user = User::factory()->create());

    $idea = $user->ideas()->create([
        'description' => 'build a thing',
    ]);

    visit('/ideas/' . $idea->id)
        ->press('@edit-button')
        ->fill('@description-field', 'build a new thing')
        ->press('@update-button')
        ->assertSee('build a new thing');
});
