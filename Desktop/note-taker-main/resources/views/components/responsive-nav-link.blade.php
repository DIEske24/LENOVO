@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full rounded-lg border border-slate-900 bg-slate-900 px-3 py-2 text-start text-sm font-semibold text-white transition duration-150 ease-in-out'
            : 'block w-full rounded-lg border border-transparent px-3 py-2 text-start text-sm font-semibold text-slate-600 hover:border-slate-200 hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-500 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
