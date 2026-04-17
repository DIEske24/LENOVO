<x-app-layout>
    <x-slot name="header">
        <h2 class="display-heading text-3xl text-slate-900">{{ $note->title }}</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto px-4">
        <div class="surface p-6 sm:p-8">
            <p class="text-slate-700 whitespace-pre-line leading-relaxed">{{ $note->body }}</p>
            <div class="mt-6 flex flex-wrap gap-2">
                <a href="{{ route('notes.edit', $note) }}" class="btn-soft">Edit</a>
                <form action="{{ route('notes.destroy', $note) }}" method="POST" onsubmit="return confirm('Delete this note?')">
                    @csrf
                    @method('DELETE')
                    <button class="rounded-xl border border-rose-200 bg-white px-4 py-2.5 text-sm font-semibold text-rose-600 transition hover:bg-rose-50">Delete</button>
                </form>
                <a href="{{ route('notes.index') }}" class="btn-soft">Back to notes</a>
            </div>
        </div>
    </div>
</x-app-layout>
