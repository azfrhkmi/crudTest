<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gray-50">
        @if(!request()->routeIs('login'))
        <div class="fixed top-6 left-6 z-50">
            <button onclick="window.history.back()" class="nike-btn-outline px-4 py-2 bg-white text-sm uppercase font-bold tracking-wider shadow-md">
                &larr; Back
            </button>
        </div>
        @endif
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div>
                <a href="/">
                    <div class="text-3xl font-black uppercase tracking-tighter text-black">Business<span class="text-blue-600">Sys</span></div>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-8 py-8 bg-white border-t-8 border-black shadow-[20px_20px_0px_0px_rgba(0,0,0,1)]">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
