<x-app-layout>
    <x-slot name="header">
        <h2 class="display-heading text-3xl text-slate-900">Create Note</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto px-4">
        <div class="surface p-6 sm:p-8">
            <form action="{{ route('notes.store') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-slate-700 font-semibold mb-2">Title</label>
                    <input type="text" name="title" value="{{ old('title') }}" placeholder="Give your note a title"
                           class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-slate-800 focus:border-slate-500 focus:ring-slate-500">
                    @error('title') <p class="text-rose-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-slate-700 font-semibold mb-2">Body</label>
                    <textarea name="body" rows="8" placeholder="Write your thoughts here"
                              class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-slate-800 focus:border-slate-500 focus:ring-slate-500">{{ old('body') }}</textarea>
                    @error('body') <p class="text-rose-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <button type="submit" class="btn-primary">Save Note</button>
                    <a href="{{ route('notes.index') }}" class="btn-soft">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
