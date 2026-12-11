<?php

use App\Models\Note;
use App\Models\User;
use App\Notifications\NotePublished;

test('non-admins get a 404 on the admin page', function () {
    $this->actingAs(User::factory()->create())->get('/admin')->assertNotFound();
});

test('admins can open the admin page', function () {
    $this->actingAs(User::factory()->create(['is_admin' => true]))->get('/admin')->assertOk();
});

test('the notification is stored in the database and shown in the app', function () {
    $user = User::factory()->create();
    $note = Note::factory()->for($user)->create(['description' => 'Remember the milk']);

    $user->notify(new NotePublished($note));

    expect($user->unreadNotifications)->toHaveCount(1);

    $this->actingAs($user)
        ->get('/notifications')
        ->assertOk()
        ->assertSee('Remember the milk');

    expect($user->fresh()->unreadNotifications)->toHaveCount(0);
});
