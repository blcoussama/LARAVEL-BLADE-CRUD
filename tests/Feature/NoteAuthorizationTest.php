<?php

use App\Models\Note;
use App\Models\User;

/*
 * Tests d'attaque IDOR : l'utilisateur B connaît (ou devine) l'identifiant
 * d'une note de A et tente d'y accéder directement par l'URL.
 */

beforeEach(function () {
    $this->owner = User::factory()->create();
    $this->attacker = User::factory()->create();
    $this->note = Note::factory()->for($this->owner)->create(['note' => 'Secret de A']);
});

test('B ne peut pas lire la note de A', function () {
    $this->actingAs($this->attacker)
        ->get(route('note.show', $this->note))
        ->assertForbidden()
        ->assertDontSee('Secret de A');
});

test('B ne peut pas ouvrir le formulaire d\'édition de la note de A', function () {
    $this->actingAs($this->attacker)
        ->get(route('note.edit', $this->note))
        ->assertForbidden()
        ->assertDontSee('Secret de A');
});

test('B ne peut pas modifier la note de A', function () {
    $this->actingAs($this->attacker)
        ->put(route('note.update', $this->note), ['note' => 'Piraté'])
        ->assertForbidden();

    expect($this->note->fresh()->note)->toBe('Secret de A');
});

test('B ne peut pas supprimer la note de A', function () {
    $this->actingAs($this->attacker)
        ->delete(route('note.destroy', $this->note))
        ->assertForbidden();

    $this->assertModelExists($this->note);
});

test('un invité ne peut rien faire sur une note', function () {
    $this->get(route('note.show', $this->note))->assertRedirect(route('login'));
    $this->put(route('note.update', $this->note), ['note' => 'Piraté'])->assertRedirect(route('login'));
    $this->delete(route('note.destroy', $this->note))->assertRedirect(route('login'));

    expect($this->note->fresh()->note)->toBe('Secret de A');
});

test('une note inexistante renvoie 404', function () {
    $this->actingAs($this->attacker)->get(route('note.show', 999999))->assertNotFound();
});
