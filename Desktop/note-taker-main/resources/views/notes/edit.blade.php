<x-app-layout>
    <x-slot name="header">
        <h2 class="display-heading text-3xl text-slate-900">Edit Note</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto px-4">
        <div class="surface p-6 sm:p-8">
            <form action="{{ route('notes.update', $note) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-slate-700 font-semibold mb-2">Title</label>
                    <input type="text" name="title" value="{{ old('title', $note->title) }}"
                           class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-slate-800 focus:border-slate-500 focus:ring-slate-500">
                    @error('title') <p class="text-rose-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-slate-700 font-semibold mb-2">Body</label>
                    <textarea name="body" rows="8"
                              class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-slate-800 focus:border-slate-500 focus:ring-slate-500">{{ old('body', $note->body) }}</textarea>
                    @error('body') <p class="text-rose-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <button type="submit" class="btn-primary">Update Note</button>
                    <a href="{{ route('notes.index') }}" class="btn-soft">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
