<?php

use App\Http\Requests\NoteRequest;
use App\Models\Note;
use App\Models\User;

test('la liste n\'affiche que les notes de l\'utilisateur connecté', function () {
    $alice = User::factory()->create();
    $bob = User::factory()->create();
    Note::factory()->for($alice)->create(['note' => 'Note privée d\'Alice']);
    Note::factory()->for($bob)->create(['note' => 'Note privée de Bob']);

    $this->actingAs($alice)
        ->get(route('note.index'))
        ->assertOk()
        ->assertSee('Note privée d\'Alice')
        ->assertDontSee('Note privée de Bob');
});

test('la liste est paginée', function () {
    $user = User::factory()->create();
    Note::factory(15)->for($user)->create();

    $this->actingAs($user)
        ->get(route('note.index'))
        ->assertOk()
        ->assertViewHas('notes', fn ($notes) => $notes->count() === 12 && $notes->total() === 15);

    $this->actingAs($user)
        ->get(route('note.index', ['page' => 2]))
        ->assertViewHas('notes', fn ($notes) => $notes->count() === 3);
});

test('un utilisateur crée une note qui lui appartient', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('note.store'), ['note' => 'Acheter du café']);

    $note = Note::sole();
    $response->assertRedirect(route('note.show', $note))->assertSessionHas('message');
    expect($note->note)->toBe('Acheter du café')
        ->and($note->user_id)->toBe($user->id);
});

test('le propriétaire ne peut pas être imposé par le formulaire', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();

    $this->actingAs($user)->post(route('note.store'), [
        'note' => 'Tentative',
        'user_id' => $other->id,
    ]);

    expect(Note::sole()->user_id)->toBe($user->id);
});

test('une note vide ou trop longue est refusée', function (?string $content) {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('note.create'))
        ->post(route('note.store'), ['note' => $content])
        ->assertRedirect(route('note.create'))
        ->assertSessionHasErrors('note');

    expect(Note::count())->toBe(0);
})->with([
    'vide' => [''],
    'absente' => [null],
    'trop longue' => [str_repeat('a', NoteRequest::MAX_LENGTH + 1)],
]);

test('le propriétaire consulte, modifie et supprime sa note', function () {
    $user = User::factory()->create();
    $note = Note::factory()->for($user)->create(['note' => 'Version 1']);

    $this->actingAs($user)->get(route('note.show', $note))->assertOk()->assertSee('Version 1');
    $this->actingAs($user)->get(route('note.edit', $note))->assertOk();

    $this->actingAs($user)
        ->put(route('note.update', $note), ['note' => 'Version 2'])
        ->assertRedirect(route('note.show', $note));
    expect($note->fresh()->note)->toBe('Version 2');

    $this->actingAs($user)
        ->delete(route('note.destroy', $note))
        ->assertRedirect(route('note.index'));
    $this->assertModelMissing($note);
});

test('supprimer son compte supprime ses notes', function () {
    $user = User::factory()->create();
    Note::factory(3)->for($user)->create();

    $this->actingAs($user)->delete('/profile', ['password' => 'password']);

    expect(Note::count())->toBe(0);
});
