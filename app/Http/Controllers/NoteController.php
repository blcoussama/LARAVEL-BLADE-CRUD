<?php

namespace App\Http\Controllers;

use App\Http\Requests\NoteRequest;
use App\Models\Note;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class NoteController extends Controller
{
    /**
     * Liste paginée des notes de l'utilisateur connecté uniquement.
     */
    public function index(Request $request): View
    {
        $notes = $request->user()
            ->notes()
            ->latest()
            ->latest('id')
            ->paginate(12);

        return view('note.index', ['notes' => $notes]);
    }

    public function create(): View
    {
        return view('note.create');
    }

    public function store(NoteRequest $request): RedirectResponse
    {
        // Le propriétaire est toujours l'utilisateur connecté (jamais une valeur du formulaire).
        $note = $request->user()->notes()->create($request->validated());

        return to_route('note.show', $note)->with('message', 'Note created successfully!');
    }

    public function show(Note $note): View
    {
        Gate::authorize('view', $note);

        return view('note.show', ['note' => $note]);
    }

    public function edit(Note $note): View
    {
        Gate::authorize('update', $note);

        return view('note.edit', ['note' => $note]);
    }

    public function update(NoteRequest $request, Note $note): RedirectResponse
    {
        Gate::authorize('update', $note);

        $note->update($request->validated());

        return to_route('note.show', $note)->with('message', 'Note updated successfully!');
    }

    public function destroy(Note $note): RedirectResponse
    {
        Gate::authorize('delete', $note);

        $note->delete();

        return to_route('note.index')->with('message', 'Note deleted successfully!');
    }
}
