<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=dm+serif+display:400&family=manrope:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8">
            <div>
                <a href="/" class="text-slate-700 hover:text-slate-900 transition">
                    <x-application-logo class="w-20 h-20 fill-current" />
                </a>
            </div>

            <div class="surface w-full sm:max-w-md mt-6 px-6 py-6 sm:px-8 sm:py-8 overflow-hidden">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
