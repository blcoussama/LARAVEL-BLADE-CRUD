<?php

use App\Models\User;

test('la page d\'accueil redirige vers la liste des notes', function () {
    $this->get('/')->assertRedirect('/note');
});

test('un invité est renvoyé vers la connexion', function () {
    $this->get('/note')->assertRedirect(route('login'));
});

test('un utilisateur non vérifié est renvoyé vers la vérification d\'e-mail', function () {
    $user = User::factory()->unverified()->create();

    $this->actingAs($user)->get('/note')->assertRedirect(route('verification.notice'));
});
