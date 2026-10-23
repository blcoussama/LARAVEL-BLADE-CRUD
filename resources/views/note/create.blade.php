<x-app-layout>
    <div class="note-container single-note">
        <h1 class="text-3xl py-4">Create new note</h1>
        <form action="{{ route('note.store') }}" method="POST" class="note">
            @csrf
            <textarea name="note" rows="10" class="note-body" maxlength="{{ \App\Http\Requests\NoteRequest::MAX_LENGTH }}"
                placeholder="Enter your note here" required>{{ old('note') }}</textarea>
            <x-input-error :messages="$errors->get('note')" class="px-5" />
            <div class="note-buttons">
                <a href="{{ route('note.index') }}" class="note-cancel-button">Cancel</a>
                <button class="note-submit-button">Submit</button>
            </div>
        </form>
    </div>
</x-app-layout>
