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
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        <style>
            .nike-btn { display: inline-flex; items-align: center; justify-content: center; padding: 0.75rem 1.5rem; border: 1px solid transparent; font-size: 1rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-radius: 0.375rem; color: #fff; background-color: #000; transition: all 0.3s ease-in-out; cursor: pointer; }
            .nike-btn:hover { background-color: #1f2937; transform: scale(1.05); }
            .nike-btn:active { transform: scale(0.95); }
            .nike-btn-outline { display: inline-flex; align-items: center; justify-content: center; padding: 0.75rem 1.5rem; border: 2px solid #000; font-size: 1rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-radius: 0.375rem; color: #000; background-color: transparent; transition: all 0.3s ease-in-out; cursor: pointer; }
            .nike-btn-outline:hover { background-color: #000; color: #fff; transform: scale(1.05); }
            .nike-btn-outline:active { transform: scale(0.95); }
            .nike-btn-danger { display: inline-flex; align-items: center; justify-content: center; padding: 0.75rem 1.5rem; border: 1px solid transparent; font-size: 1rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-radius: 0.375rem; color: #fff; background-color: #dc2626; transition: all 0.3s ease-in-out; cursor: pointer; }
            .nike-btn-danger:hover { background-color: #b91c1c; transform: scale(1.05); }
            .nike-btn-danger:active { transform: scale(0.95); }
            .nike-card { background-color: #fff; padding: 1.5rem; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); border: 1px solid #f3f4f6; }
            .nike-heading { font-weight: 900; font-size: 2.25rem; letter-spacing: -0.05em; text-transform: uppercase; color: #111827; }
            .nike-input { display: block; width: 100%; border: 1px solid #d1d5db; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); border-radius: 0.375rem; font-weight: 500; color: #111827; background-color: #f9fafb; padding: 0.5rem 0.75rem; }
            .nike-input:focus { border-color: #000; outline: none; box-shadow: 0 0 0 1px #000; }
        </style>
    </head>
    <body class="font-sans antialiased bg-gray-50 text-black">
        @php $adText = \App\Models\SiteSetting::where('key', 'homepage_ad_text')->first()?->value; @endphp
        @if(!empty($adText))
        <div class="bg-[#E4FF00] text-black text-center font-bold uppercase tracking-widest text-sm py-2 shadow-md relative z-50">
            {{ $adText }}
        </div>
        @endif
        <div class="min-h-screen">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow relative">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex items-center gap-6">
                        <button onclick="window.history.back()" class="nike-btn-outline px-4 py-2 text-sm">
                            &larr; Back
                        </button>
                        <div class="w-full">
                            {{ $header }}
                        </div>
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
