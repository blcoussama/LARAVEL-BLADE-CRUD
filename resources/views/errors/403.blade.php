{{-- Page 403 : layout applicatif si l'utilisateur est connecté, layout invité sinon. --}}
<x-dynamic-component :component="auth()->check() ? 'app-layout' : 'guest-layout'">
    <div class="note-container text-center py-10">
        <h1 class="text-3xl font-semibold text-gray-800">403 | Forbidden</h1>
        <p class="mt-4 text-gray-600">You are not allowed to access this note.</p>
        @auth
            <a href="{{ route('note.index') }}" class="mt-6 inline-block underline text-gray-700">Back to my notes</a>
        @endauth
    </div>
</x-dynamic-component>
