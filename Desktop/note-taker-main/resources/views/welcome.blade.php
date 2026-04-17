<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Note Taker') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center px-4">
    <div class="surface max-w-xl w-full p-8 sm:p-10 text-center">
        <p class="text-sm font-semibold uppercase tracking-[0.22em] text-slate-500">Your Personal Workspace</p>
        <h1 class="display-heading mt-3 text-5xl sm:text-6xl text-slate-900">Note Taker</h1>
        <p class="mt-4 text-slate-600">Capture thoughts, organize ideas, and keep everything in one clean space.</p>

        <div class="mt-8 grid gap-3 sm:grid-cols-2">
            <a href="{{ route('login') }}" class="btn-primary w-full">Login</a>
            <a href="{{ route('register') }}" class="btn-soft w-full">Register</a>
        </div>
    </div>
</body>
</html>
