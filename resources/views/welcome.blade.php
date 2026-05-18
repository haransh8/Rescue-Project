<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RescueCore | Admin Portal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Outfit:wght@700;800;900&display=swap" rel="stylesheet">
</head>
<body class="bg-slate-50 text-slate-800 antialiased font-sans">
    @auth
        <script>window.location.href = "{{ Auth::user()->hasRole('super_admin') ? route('admin.reports.index') : url('/dashboard') }}";</script>
    @endauth
    <div class="relative min-h-screen flex flex-col items-center justify-center selection:bg-red-500/10">
        <!-- Subtle Light Background Blobs -->
        <div class="fixed inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] bg-red-500/5 blur-[120px] rounded-full"></div>
            <div class="absolute bottom-[10%] -right-[10%] w-[30%] h-[50%] bg-blue-500/5 blur-[120px] rounded-full"></div>
        </div>

        <main class="relative z-10 w-full max-w-2xl px-6 text-center">
            <div class="flex flex-col items-center mb-12">
                <div class="flex items-center justify-center w-16 h-16 bg-red-600 rounded-2xl shadow-xl shadow-red-600/20 mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <h1 class="text-4xl md:text-6xl font-black text-slate-900 tracking-tight font-display mb-4">
                    RESCUE<span class="text-red-600">CORE</span>
                </h1>
                <p class="text-slate-600 text-lg md:text-xl max-w-lg mx-auto leading-relaxed">
                    Disaster Rescue Coordination Platform. <br>
                    <span class="text-slate-400 text-xs font-bold uppercase tracking-widest mt-2 block">Administrative Backend</span>
                </p>
            </div>

            <div class="flex flex-col gap-4">
                <a href="{{ route('map.index') }}" class="flex items-center justify-center px-8 py-5 bg-red-600 text-white font-extrabold rounded-xl hover:bg-red-500 shadow-xl shadow-red-600/30 transition-all text-xl">
                    ⚠️ View Live Situation Map
                </a>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="flex items-center justify-center px-8 py-4 bg-white border border-slate-200 text-slate-800 font-bold rounded-xl hover:bg-slate-50 transition-all shadow-sm">
                            Open Command Center
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="flex items-center justify-center px-8 py-4 bg-white border border-slate-200 text-slate-800 font-bold rounded-xl hover:bg-slate-50 transition-all shadow-sm">
                            Agency Login
                        </a>
                        <a href="{{ route('agency.register') }}" class="flex items-center justify-center px-8 py-4 bg-slate-100 border border-slate-200/80 text-slate-700 font-bold rounded-xl hover:bg-slate-200 transition-all">
                            Register Agency
                        </a>
                    @endauth
                </div>
            </div>

            @auth
                <p class="mt-8 text-sm text-slate-500">
                    Logged in as <span class="text-slate-700 font-bold">{{ Auth::user()->name }}</span>
                </p>
            @endauth
        </main>

        <footer class="absolute bottom-8 text-center text-xs text-slate-400 tracking-wider uppercase font-bold">
            &copy; 2026 Mission Critical Systems | build v1.0.5
        </footer>
    </div>
</body>
</html>
