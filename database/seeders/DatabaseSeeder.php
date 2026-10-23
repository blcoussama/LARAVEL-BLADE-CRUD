<?php

namespace Database\Seeders;

use App\Models\Note;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Données de démonstration (factices) : deux comptes vérifiés,
     * chacun avec ses propres notes, pour constater l'isolation entre utilisateurs.
     */
    public function run(): void
    {
        $alice = User::factory()->create([
            'name' => 'Alice Demo',
            'email' => 'alice@example.com',
            'password' => 'password',
        ]);

        $bob = User::factory()->create([
            'name' => 'Bob Demo',
            'email' => 'bob@example.com',
            'password' => 'password',
        ]);

        Note::factory(30)->for($alice)->create();
        Note::factory(5)->for($bob)->create();
    }
}
