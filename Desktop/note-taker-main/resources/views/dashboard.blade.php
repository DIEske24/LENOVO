<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center gap-4">
            <h2 class="display-heading text-3xl text-slate-900">Dashboard</h2>
            <a href="{{ route('notes.create') }}" class="btn-primary">New Note</a>
        </div>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto px-4">
        <div class="mb-6">
            <h3 class="display-heading text-4xl text-slate-900">Welcome back, {{ auth()->user()->name }}</h3>
            <p class="text-slate-600 mt-1">All your notes in one place.</p>
        </div>

        @if(session('success'))
            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        @php
            $notes = auth()->user()->notes()->latest()->get();
        @endphp

        @if($notes->isEmpty())
            <div class="surface text-center py-16 px-6">
                <p class="text-slate-500 text-lg">No notes yet.</p>
                <a href="{{ route('notes.create') }}" class="mt-4 btn-primary">
                    Create your first note
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($notes as $note)
                    <div class="surface p-5 transition hover:-translate-y-0.5 hover:shadow-2xl flex flex-col justify-between">
                        <div>
                            <h4 class="text-lg font-extrabold text-slate-900 mb-2">{{ $note->title }}</h4>
                            <p class="text-slate-600 text-sm">{{ Str::limit($note->body, 120) }}</p>
                        </div>
                        <div class="mt-4 flex justify-between items-center">
                            <span class="text-xs text-slate-400">{{ $note->created_at->diffForHumans() }}</span>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('notes.show', $note) }}" class="btn-soft !px-3 !py-1.5 !text-xs">View</a>
                                <a href="{{ route('notes.edit', $note) }}" class="btn-soft !px-3 !py-1.5 !text-xs">Edit</a>
                                <form action="{{ route('notes.destroy', $note) }}" method="POST" onsubmit="return confirm('Delete this note?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-50">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
