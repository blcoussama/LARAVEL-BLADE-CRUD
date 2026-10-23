<?php

namespace App\Policies;

use App\Models\Note;
use App\Models\User;

/**
 * Une note n'est visible et modifiable que par son auteur.
 * Toute autre tentative (accès par identifiant deviné) reçoit un 403.
 */
class NotePolicy
{
    public function view(User $user, Note $note): bool
    {
        return $this->owns($user, $note);
    }

    public function update(User $user, Note $note): bool
    {
        return $this->owns($user, $note);
    }

    public function delete(User $user, Note $note): bool
    {
        return $this->owns($user, $note);
    }

    private function owns(User $user, Note $note): bool
    {
        return (int) $note->user_id === (int) $user->getKey();
    }
}
