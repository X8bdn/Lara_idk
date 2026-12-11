<?php

namespace App\Policies;

use App\Models\Note;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class NotePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    // Someone else's note must look exactly like a note that does not exist (404, not 403).
    public function view(User $user, Note $note): Response
    {
        return $note->user->is($user) ? Response::allow() : Response::denyAsNotFound();
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Note $note): Response
    {
        return $note->user->is($user) ? Response::allow() : Response::denyAsNotFound();
    }

    public function delete(User $user, Note $note): Response
    {
        return $this->update($user, $note);
    }
}
