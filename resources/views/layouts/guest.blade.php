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
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-200 antialiased bg-[#0F172A]">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 hero-gradient">
            <link rel="stylesheet" href="{{ asset('css/premium.css') }}">
            <div>
                <a href="/">
                    <div class="w-16 h-16 bg-amber-500 rounded-xl flex items-center justify-center font-black text-[#0F172A] text-2xl shadow-xl shadow-amber-500/20">J</div>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-8 py-8 bg-[#1E293B]/80 backdrop-blur-xl border border-amber-500/20 shadow-2xl overflow-hidden sm:rounded-2xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
