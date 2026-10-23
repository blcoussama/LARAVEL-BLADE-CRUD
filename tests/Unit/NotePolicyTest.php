<?php

use App\Models\Note;
use App\Models\User;
use App\Policies\NotePolicy;

function userWithId(int $id): User
{
    $user = new User;
    $user->id = $id;

    return $user;
}

function noteOwnedBy(int $userId): Note
{
    $note = new Note;
    $note->user_id = $userId;

    return $note;
}

test('l\'auteur peut voir, modifier et supprimer sa note', function (string $ability) {
    expect((new NotePolicy)->{$ability}(userWithId(1), noteOwnedBy(1)))->toBeTrue();
})->with(['view', 'update', 'delete']);

test('un autre utilisateur ne peut ni voir, ni modifier, ni supprimer la note', function (string $ability) {
    expect((new NotePolicy)->{$ability}(userWithId(2), noteOwnedBy(1)))->toBeFalse();
})->with(['view', 'update', 'delete']);
