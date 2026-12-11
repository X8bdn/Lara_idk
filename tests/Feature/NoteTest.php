<?php

use App\Models\Note;
use App\Models\User;
use App\Notifications\NotePublished;
use Illuminate\Support\Facades\Notification;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->other = User::factory()->create();
});

test('the index lists only my own notes', function () {
    Note::factory()->for($this->user)->create(['description' => 'My own note']);
    Note::factory()->for($this->other)->create(['description' => 'Somebody else note']);

    $this->actingAs($this->user)
        ->get('/notes')
        ->assertOk()
        ->assertSee('My own note')
        ->assertDontSee('Somebody else note');
});

test('I can create a note and it is linked to me', function () {
    Notification::fake();

    $this->actingAs($this->user)
        ->post('/notes', ['description' => 'Buy milk', 'state' => 'pending'])
        ->assertRedirect('/notes');

    $this->assertDatabaseHas('notes', ['description' => 'Buy milk', 'user_id' => $this->user->id]);
});

test('creating a note sends the NotePublished notification', function () {
    Notification::fake();

    $this->actingAs($this->user)->post('/notes', ['description' => 'Buy milk']);

    Notification::assertSentTo($this->user, NotePublished::class);
});

test('an invalid note is rejected', function () {
    $this->actingAs($this->user)
        ->post('/notes', ['description' => '', 'state' => 'nonsense'])
        ->assertSessionHasErrors(['description', 'state']);

    expect(Note::count())->toBe(0);
});

test('I can edit my note', function () {
    $note = Note::factory()->for($this->user)->create();

    $this->actingAs($this->user)
        ->patch("/notes/{$note->id}", ['description' => 'Changed text', 'state' => 'done'])
        ->assertRedirect("/notes/{$note->id}");

    expect($note->fresh())->description->toBe('Changed text')->state->toBe('done');
});

test('I can delete my note', function () {
    $note = Note::factory()->for($this->user)->create();

    $this->actingAs($this->user)->delete("/notes/{$note->id}")->assertRedirect('/notes');

    $this->assertModelMissing($note);
});

test('someone else\'s note looks like it does not exist (404)', function () {
    $note = Note::factory()->for($this->other)->create();

    $this->actingAs($this->user);

    $this->get("/notes/{$note->id}")->assertNotFound();
    $this->get("/notes/{$note->id}/edit")->assertNotFound();
    $this->patch("/notes/{$note->id}", ['description' => 'hacked'])->assertNotFound();
    $this->delete("/notes/{$note->id}")->assertNotFound();

    $this->assertModelExists($note);
});

test('deleting a user deletes their notes', function () {
    Note::factory()->for($this->user)->count(2)->create();

    $this->user->delete();

    expect(Note::count())->toBe(0);
});
