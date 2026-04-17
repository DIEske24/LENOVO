<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="display-heading text-3xl text-slate-900">My Notes</h2>
            <a href="{{ route('notes.create') }}" class="btn-primary">New Note</a>
        </div>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto px-4">
        @if(session('success'))
            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        @forelse($notes as $note)
            <div class="surface p-5 mb-4">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h3 class="text-xl font-extrabold text-slate-900">{{ $note->title }}</h3>
                        <p class="text-slate-600 mt-1">{{ Str::limit($note->body, 140) }}</p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500">{{ $note->updated_at->diffForHumans() }}</span>
                </div>

                <div class="mt-4 flex flex-wrap gap-2">
                    <a href="{{ route('notes.show', $note) }}" class="btn-soft !px-3.5 !py-2 !text-xs">Open</a>
                    <a href="{{ route('notes.edit', $note) }}" class="btn-soft !px-3.5 !py-2 !text-xs">Edit</a>
                    <form action="{{ route('notes.destroy', $note) }}" method="POST" onsubmit="return confirm('Delete this note?')">
                        @csrf
                        @method('DELETE')
                        <button class="rounded-xl border border-rose-200 bg-white px-3.5 py-2 text-xs font-semibold text-rose-600 transition hover:bg-rose-50">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="surface text-center py-16 px-6">
                <p class="text-slate-500 text-lg">No notes yet. Create one to get started.</p>
                <a href="{{ route('notes.create') }}" class="mt-4 btn-primary">Create Note</a>
            </div>
        @endforelse
    </div>
</x-app-layout>
