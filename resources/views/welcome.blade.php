<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Business System') }}</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-white text-black font-sans antialiased min-h-screen flex flex-col pt-[40px]">
        @if(!empty($adText))
        <div class="fixed top-0 left-0 right-0 bg-[#E4FF00] text-black text-center font-bold uppercase tracking-widest text-sm py-2 z-50">
            {{ $adText }}
        </div>
        @endif

        <header class="p-6 lg:p-8 flex justify-between items-center bg-white border-b-4 border-black">
            <div class="text-3xl font-black uppercase tracking-tighter">Business<span class="text-black italic">System</span></div>
            @if (Route::has('login'))
                <nav class="flex gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="nike-btn-outline">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="nike-btn">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="nike-btn-outline">Register</a>
                        @endif
                    @endauth
                </nav>
            @endif
        </header>

        <main class="flex-grow flex flex-col items-center justify-center text-center p-6">
            <h1 class="text-6xl md:text-9xl font-black uppercase tracking-tighter mb-6">Manage Better.</h1>
            <p class="text-xl md:text-2xl font-bold text-gray-500 uppercase tracking-widest mb-12 max-w-2xl">
                Built for performance. Engineered for scale.
            </p>
            <div>
                @auth
                    <a href="{{ url('/dashboard') }}" class="nike-btn text-xl px-12 py-6">Enter System</a>
                @else
                    <a href="{{ route('register') }}" class="nike-btn text-xl px-12 py-6">Join Now</a>
                @endauth
            </div>
        </main>
    </body>
</html>
