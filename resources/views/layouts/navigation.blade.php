<nav x-data="{ open: false }" class="bg-[#2C3E50] border-b border-white/10 sticky top-0 z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-14">
            <div class="flex items-center gap-8">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    @php
                        $logoRoute = url('/');
                        if (Auth::check()) {
                            $logoRoute = Auth::user()->hasRole('super_admin') ? route('admin.reports.index') : route('dashboard');
                        }
                    @endphp
                    <a href="{{ $logoRoute }}" class="flex items-center gap-2 group">
                        <span class="text-2xl font-bold font-display uppercase tracking-wider text-white">RescueCore</span>
                        <span class="flex h-2 w-2 relative ml-1">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#C0392B] opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-[#C0392B]"></span>
                        </span>
                    </a>
                </div>

                <!-- Desktop Navigation Links -->
                <div class="hidden space-x-4 sm:flex items-center">
                    @auth
                        @php
                            $dashboardRoute = route('dashboard');
                            if (Auth::user()->hasRole('super_admin')) {
                                $dashboardRoute = route('admin.reports.index');
                            }
                            $isDashboardActive = request()->routeIs('dashboard') || request()->routeIs('admin.reports.index');
                        @endphp
                        
                        <a href="{{ $dashboardRoute }}" class="px-3 h-14 flex items-center text-sm font-semibold tracking-wide transition-all duration-200 border-b-2 font-display uppercase {{ $isDashboardActive ? 'border-[#C0392B] text-[#C0392B]' : 'border-transparent text-white/90 hover:text-white hover:border-[#C0392B]' }}">
                            Dashboard
                        </a>
                    @endauth

                    <a href="{{ route('map.index') }}" class="px-3 h-14 flex items-center text-sm font-semibold tracking-wide transition-all duration-200 border-b-2 font-display uppercase {{ request()->routeIs('map.index') ? 'border-[#C0392B] text-[#C0392B]' : 'border-transparent text-white/90 hover:text-white hover:border-[#C0392B]' }}">
                        Live Map
                    </a>

                    @auth
                        @php
                            $unreadCount = 0;
                            if (Auth::user()->agency_id) {
                                $unreadCount = \App\Models\Message::where('receiver_agency_id', Auth::user()->agency_id)
                                    ->where('is_read', false)->count();
                            }
                        @endphp
                        <a href="{{ route('chat.index') }}" class="px-3 h-14 flex items-center text-sm font-semibold tracking-wide transition-all duration-200 border-b-2 font-display uppercase {{ request()->routeIs('chat.*') ? 'border-[#C0392B] text-[#C0392B]' : 'border-transparent text-white/90 hover:text-white hover:border-[#C0392B]' }}">
                            <span class="flex items-center gap-1.5">
                                Messages
                                @if($unreadCount > 0)
                                    <span id="nav-msg-badge" class="inline-flex items-center justify-center px-2 py-0.5 rounded-full bg-[#C0392B] text-white text-[10px] font-black">
                                        {{ $unreadCount }}
                                    </span>
                                @endif
                            </span>
                        </a>

                        @if(Auth::user()->agency_id)
                            <a href="{{ route('resources.index') }}" class="px-3 h-14 flex items-center text-sm font-semibold tracking-wide transition-all duration-200 border-b-2 font-display uppercase {{ request()->routeIs('resources.index') ? 'border-[#C0392B] text-[#C0392B]' : 'border-transparent text-white/90 hover:text-white hover:border-[#C0392B]' }}">
                                Resources
                            </a>
                        @endif
                    @endauth

                    @if(Auth::check() && !Auth::user()->hasRole('super_admin'))
                        @php
                            $hasActiveAlerts = \App\Models\Alert::where('is_active', true)->exists();
                            $isAlertsActive = request()->routeIs('alerts.*');
                        @endphp
                        <a href="{{ route('alerts.index') }}" class="px-3 h-14 flex items-center text-sm font-semibold tracking-wide transition-all duration-200 border-b-2 font-display uppercase {{ $isAlertsActive ? 'border-[#C0392B] text-[#C0392B]' : 'border-transparent text-white/90 hover:text-white hover:border-[#C0392B]' }}">
                            <span class="flex items-center gap-1.5">
                                Alerts
                                @if($hasActiveAlerts)
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#C0392B] animate-pulse"></span>
                                @endif
                            </span>
                        </a>
                    @endif

                    @role('super_admin')
                        @php
                            $navPending = \App\Models\Agency::where('status', 'pending')->count();
                            $isAdminActive = request()->routeIs('admin.agencies*') || request()->routeIs('admin.management*');
                        @endphp
                        <a href="{{ route('admin.agencies.index') }}" class="px-3 h-14 flex items-center text-sm font-semibold tracking-wide transition-all duration-200 border-b-2 font-display uppercase {{ $isAdminActive ? 'border-[#C0392B] text-[#C0392B]' : 'border-transparent text-white/90 hover:text-white hover:border-[#C0392B]' }}">
                            <span class="flex items-center gap-1.5">
                                Approvals
                                @if($navPending > 0)
                                    <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-[4px] bg-[#E67E22] text-white text-[10px] font-black">
                                        {{ $navPending }}
                                    </span>
                                @endif
                            </span>
                        </a>
                        <a href="{{ route('admin.management.agencies') }}" class="px-3 h-14 flex items-center text-sm font-semibold tracking-wide transition-all duration-200 border-b-2 font-display uppercase {{ request()->routeIs('admin.management.agencies') ? 'border-[#C0392B] text-[#C0392B]' : 'border-transparent text-white/90 hover:text-white hover:border-[#C0392B]' }}">
                            Network
                        </a>
                    @endrole
                </div>
            </div>

            <!-- Settings & Session Control -->
            <div class="hidden sm:flex sm:items-center sm:gap-4">
                @auth
                    <div class="flex items-center gap-3 bg-white/5 border border-white/10 rounded-[6px] px-3.5 py-1">
                        <div class="flex flex-col text-right">
                            <span class="text-xs font-bold text-white leading-none">{{ Auth::user()->name }}</span>
                            <span class="text-[9px] text-white/60 uppercase tracking-widest font-semibold mt-0.5">
                                {{ Auth::user()->hasRole('super_admin') ? 'Super Admin' : (Auth::user()->agency?->name ?? 'User') }}
                            </span>
                        </div>
                        
                        <!-- Direct Sign Out Icon Button -->
                        <form method="POST" action="{{ route('logout') }}" class="border-l border-white/10 pl-2.5">
                            @csrf
                            <button type="submit" class="text-white/60 hover:text-[#C0392B] transition-colors duration-150 p-1 rounded-[6px]" title="Logout">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </button>
                        </form>
                    </div>
                @else
                    <div class="flex items-center gap-3">
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-white/80 hover:text-white transition-colors duration-155">Login</a>
                        <a href="{{ route('agency.register') }}" class="px-3.5 py-1.5 bg-[#C0392B] hover:bg-[#A93226] text-white font-bold text-xs rounded-[6px] transition-all duration-150">Register Agency</a>
                    </div>
                @endauth
            </div>

            <!-- Hamburger (Mobile) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-[6px] text-white/60 hover:text-white hover:bg-white/5 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (Mobile) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#2C3E50] border-t border-white/10 px-4 py-4 space-y-3">
        <div class="space-y-1">
            @auth
                @php
                    $respDashboardRoute = route('dashboard');
                    if (Auth::user()->hasRole('super_admin')) {
                        $respDashboardRoute = route('admin.reports.index');
                    }
                @endphp
                <a href="{{ $respDashboardRoute }}" class="block px-4 py-2.5 rounded-[6px] text-sm font-semibold {{ request()->routeIs('dashboard') || request()->routeIs('admin.reports.index') ? 'bg-white/10 text-white' : 'text-white/70 hover:text-white' }}">
                    💻 Dashboard
                </a>
            @endauth

            <a href="{{ route('map.index') }}" class="block px-4 py-2.5 rounded-[6px] text-sm font-semibold {{ request()->routeIs('map.index') ? 'bg-white/10 text-white' : 'text-white/70 hover:text-white' }}">
                🗺️ Live Map
            </a>

            @auth
                <a href="{{ route('chat.index') }}" class="block px-4 py-2.5 rounded-[6px] text-sm font-semibold {{ request()->routeIs('chat.*') ? 'bg-white/10 text-white' : 'text-white/70 hover:text-white' }}">
                    💬 Messages
                </a>

                @if(Auth::user()->agency_id)
                    <a href="{{ route('resources.index') }}" class="block px-4 py-2.5 rounded-[6px] text-sm font-semibold {{ request()->routeIs('resources.index') ? 'bg-white/10 text-white' : 'text-white/70 hover:text-white' }}">
                        📦 Resources
                    </a>
                @endif
            @endauth

            @if(Auth::check() && !Auth::user()->hasRole('super_admin'))
                <a href="{{ route('alerts.index') }}" class="block px-4 py-2.5 rounded-[6px] text-sm font-semibold {{ request()->routeIs('alerts.*') ? 'bg-white/10 text-white' : 'text-white/70 hover:text-white' }}">
                    🚨 Alerts
                </a>
            @endif

            @role('super_admin')
                <a href="{{ route('admin.agencies.index') }}" class="block px-4 py-2.5 rounded-[6px] text-sm font-semibold {{ request()->routeIs('admin.agencies*') ? 'bg-white/10 text-white' : 'text-white/70 hover:text-white' }}">
                    ⚙️ Admin Approvals
                </a>
                <a href="{{ route('admin.management.agencies') }}" class="block px-4 py-2.5 rounded-[6px] text-sm font-semibold {{ request()->routeIs('admin.management.agencies') ? 'bg-white/10 text-white' : 'text-white/70 hover:text-white' }}">
                    🏢 Agency Network
                </a>
            @endrole
        </div>

        <!-- Responsive Options Section -->
        <div class="pt-4 border-t border-white/10">
            @auth
                <div class="px-4 mb-3">
                    <div class="font-bold text-white text-sm">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-white/60">{{ Auth::user()->email }}</div>
                </div>

                <div class="space-y-1">
                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 rounded-[6px] text-sm font-semibold text-white/70 hover:text-white">
                        👤 Profile Settings
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 rounded-[6px] text-sm font-semibold text-[#C0392B] hover:text-red-400">
                            🚪 Log Out
                        </button>
                    </form>
                </div>
            @else
                <div class="grid grid-cols-2 gap-2 px-2">
                    <a href="{{ route('login') }}" class="flex items-center justify-center py-2.5 border border-white/10 rounded-[6px] text-sm font-semibold text-white hover:text-white bg-white/5">
                        Log In
                    </a>
                    <a href="{{ route('agency.register') }}" class="flex items-center justify-center py-2.5 bg-[#C0392B] rounded-[6px] text-sm font-semibold text-white hover:bg-[#A93226]">
                        Register
                    </a>
                </div>
            @endauth
        </div>
    </div>
</nav>
