<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>RescueCore - Coordinate. Respond. Save Lives.</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&family=DM+Sans:wght@400;500;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'DM Sans', 'Inter', sans-serif;
            background-color: #F4F6F8;
            color: #1C2833;
        }
        .font-display {
            font-family: 'Rajdhani', sans-serif;
        }
    </style>
</head>
<body class="antialiased">
    <div class="min-h-screen flex flex-col md:flex-row">
        <!-- Left Side: 45% solid #2C3E50 -->
        <div class="w-full md:w-[45%] bg-[#2C3E50] text-white p-12 md:p-16 flex flex-col justify-between relative overflow-hidden min-h-[40vh] md:min-h-screen">
            <!-- Background tactical grid lines visual effect -->
            <div class="absolute inset-0 opacity-[0.03] pointer-events-none">
                <svg width="100%" height="100%">
                    <defs>
                        <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
                            <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="1"/>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#grid)" />
                </svg>
            </div>
            
            <div class="relative z-10 my-auto space-y-8">
                <div>
                    <h1 class="text-5xl md:text-6xl font-bold font-display tracking-wider text-white">RESCUECORE</h1>
                    <p class="text-[#DDE3EA]/80 text-lg md:text-xl font-medium tracking-wide mt-2">Coordinate. Respond. Save Lives.</p>
                </div>
                
                <div class="space-y-6 pt-8 border-t border-white/10 max-w-md">
                    <div class="flex items-start gap-4">
                        <div class="h-10 w-10 bg-[#C0392B] rounded-[6px] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-base font-display uppercase tracking-wider text-white">National Agency Network</h3>
                            <p class="text-sm text-[#DDE3EA]/70 mt-0.5">Real-time tracking of all approved active emergency units.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <div class="h-10 w-10 bg-[#E67E22] rounded-[6px] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 15c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-base font-display uppercase tracking-wider text-white">Emergency Broadcasts</h3>
                            <p class="text-sm text-[#DDE3EA]/70 mt-0.5">Instant coordination alerts synchronized instantly across agencies.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="h-10 w-10 bg-emerald-600 rounded-[6px] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-base font-display uppercase tracking-wider text-white">Tactical Security</h3>
                            <p class="text-sm text-[#DDE3EA]/70 mt-0.5">Secure, end-to-end encrypted dispatch environment.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-xs text-[#DDE3EA]/40 mt-auto pt-8 border-t border-white/5">
                © {{ date('Y') }} RescueCore platform. All rights reserved.
            </div>
        </div>

        <!-- Right Side: 55% white background, login form centered vertically -->
        <div class="w-full md:w-[55%] bg-white p-8 md:p-16 flex flex-col justify-center items-center">
            <div class="w-full max-w-md space-y-8">
                <div>
                    <h2 class="text-3xl font-black font-display uppercase tracking-wide text-[#2C3E50]">Security Access Control</h2>
                    <p class="text-sm text-[#6B7C93] font-medium mt-1">Provide your credentials to establish secure session.</p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-[#2C3E50] mb-2">Agency/Admin Email Address</label>
                        <input id="email" 
                               class="block w-full px-4 py-3 bg-[#F4F6F8] border border-[#DDE3EA] rounded-[6px] text-sm text-[#1C2833] placeholder-[#6B7C93] focus:outline-none focus:border-[#C0392B] focus:bg-white transition-all font-medium" 
                               type="email" 
                               name="email" 
                               value="{{ old('email') }}" 
                               required 
                               autofocus 
                               autocomplete="off" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#2C3E50]">Security Access Key</label>
                            @if (Route::has('password.request'))
                                <a class="text-xs font-bold text-[#C0392B] hover:underline transition-colors" href="{{ route('password.request') }}">
                                    Forgot Key?
                                </a>
                            @endif
                        </div>
                        <input id="password" 
                               class="block w-full px-4 py-3 bg-[#F4F6F8] border border-[#DDE3EA] rounded-[6px] text-sm text-[#1C2833] placeholder-[#6B7C93] focus:outline-none focus:border-[#C0392B] focus:bg-white transition-all font-medium"
                               type="password"
                               name="password"
                               required 
                               autocomplete="off" 
                               placeholder="••••••••" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer">
                            <input id="remember_me" type="checkbox" class="rounded border-[#DDE3EA] bg-[#F4F6F8] text-[#C0392B] focus:ring-[#C0392B] h-4 w-4" name="remember">
                            <span class="ms-2 text-xs font-bold uppercase tracking-wider text-[#6B7C93]">{{ __('Keep me signed in') }}</span>
                        </label>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full py-3.5 bg-[#C0392B] hover:bg-[#A93226] text-white font-bold rounded-[6px] transition-all tracking-wider font-display text-sm uppercase shadow-none border-0">
                            Establish Connection
                        </button>
                    </div>

                    <div class="text-center pt-2">
                        <span class="text-xs text-[#6B7C93]">Need to register a response agency?</span>
                        <a href="{{ route('agency.register') }}" class="text-xs font-bold text-[#C0392B] hover:underline ml-1 transition-colors">Register here</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
