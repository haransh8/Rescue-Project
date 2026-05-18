@props(['maxWidth' => 'sm:max-w-md'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Rescue Platform') }}</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&family=DM+Sans:wght@400;500;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body {
                font-family: 'DM Sans', 'Inter', sans-serif;
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-slate-50 text-slate-800 selection:bg-red-500/10">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-slate-50 relative overflow-hidden">
            <!-- Subtle Light Background Blobs -->
            <div class="absolute -left-48 -top-48 w-96 h-96 bg-red-500/5 rounded-full blur-3xl"></div>
            <div class="absolute -right-48 -bottom-48 w-96 h-96 bg-indigo-500/5 rounded-full blur-3xl"></div>

            <div class="relative z-10">
                <a href="/">
                    <x-application-logo class="w-16 h-16 fill-current text-red-600 hover:scale-105 transition-transform duration-150" />
                </a>
            </div>

            <div class="w-full {{ $maxWidth }} mt-6 px-8 py-8 bg-white border border-slate-200/80 shadow-xl overflow-hidden sm:rounded-3xl relative z-10">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
