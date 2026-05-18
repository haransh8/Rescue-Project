<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&family=DM+Sans:wght@400;500;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('styles')
    </head>
    <body class="font-sans antialiased bg-[#F4F6F8] text-[#1C2833] selection:bg-[#C0392B]/10">
        <!-- Top Live Bar (30px Height) -->
        <div id="top-live-bar" class="w-full text-white font-display flex items-center justify-center transition-colors duration-300 relative z-50 shadow-sm shrink-0" style="height: 30px; font-size: 13px; background-color: #2C3E50;">
            <span id="top-live-bar-text" class="tracking-wider font-bold flex items-center uppercase">
                ● LIVE &nbsp;|&nbsp; 0 Agencies Active &nbsp;|&nbsp; 0 Alerts Open &nbsp;|&nbsp; Last sync: 0s ago
            </span>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                let lastSyncSeconds = 0;
                let activeAgencies = 0;
                let activeAlerts = 0;

                function updateLiveBarText() {
                    const liveBar = document.getElementById('top-live-bar');
                    const textSpan = document.getElementById('top-live-bar-text');
                    if (!liveBar || !textSpan) return;

                    textSpan.innerHTML = `● LIVE &nbsp;|&nbsp; ${activeAgencies} Agencies Active &nbsp;|&nbsp; ${activeAlerts} Alert${activeAlerts === 1 ? '' : 's'} Open &nbsp;|&nbsp; Last sync: ${lastSyncSeconds}s ago`;
                    
                    if (activeAlerts > 0) {
                        liveBar.style.backgroundColor = '#C0392B';
                    } else {
                        liveBar.style.backgroundColor = '#2C3E50';
                    }
                }

                function fetchStatus() {
                    fetch('/api/status')
                        .then(res => res.json())
                        .then(data => {
                            activeAgencies = data.active_agencies || 0;
                            activeAlerts = data.active_alerts || 0;
                            lastSyncSeconds = 0;
                            updateLiveBarText();
                        })
                        .catch(err => console.error("Failed to fetch live status", err));
                }

                fetchStatus();

                setInterval(() => {
                    lastSyncSeconds++;
                    updateLiveBarText();
                }, 1000);

                setInterval(fetchStatus, 15000);
            });
        </script>

        <div class="min-h-screen bg-[#F4F6F8]">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white border-b border-slate-200 shadow-sm relative z-30">
                    <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="relative z-10">
                {{ $slot }}
            </main>
        </div>

        {{-- ── Global Emergency Alert Banner (WebSocket-driven) ── --}}
        @auth
        @if(Auth::user()->agency_id)
        <div id="global-alert-banner"
             class="hidden fixed top-0 inset-x-0 z-[9999] flex items-start justify-between px-6 py-4 shadow-2xl text-white text-sm font-medium pointer-events-auto">
            <div class="flex items-center gap-3">
                <span id="gab-icon" class="text-2xl animate-bounce"></span>
                <div>
                    <p id="gab-title" class="font-bold text-base"></p>
                    <p id="gab-desc" class="opacity-90 text-sm"></p>
                </div>
            </div>
            <button onclick="document.getElementById('global-alert-banner').classList.add('hidden')"
                    class="ml-8 shrink-0 text-white opacity-70 hover:opacity-100 text-xl font-bold leading-none">✕</button>
        </div>

        <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof window.Echo === 'undefined') return;

            const agencyId = '{{ Auth::user()->agency_id }}';
            const banner   = document.getElementById('global-alert-banner');
            const bgMap    = { critical: 'bg-red-700', high: 'bg-orange-600', medium: 'bg-yellow-500', low: 'bg-blue-600' };
            const iconMap  = { critical: '🚨', high: '🔴', medium: '🟡', low: '🔵' };

            window.Echo.channel(`agency.${agencyId}.alerts`)
                .listen('AlertIssued', function (e) {
                    // Strip old bg class and apply severity colour
                    banner.className = banner.className.replace(/bg-\S+/g, '').trim();
                    banner.classList.add(bgMap[e.severity] ?? 'bg-red-700');

                    document.getElementById('gab-icon').textContent  = iconMap[e.severity] ?? '🚨';
                    document.getElementById('gab-title').textContent = e.title;
                    document.getElementById('gab-desc').textContent  = e.description;

                    banner.classList.remove('hidden');
                    setTimeout(() => banner.classList.add('hidden'), 30000);
                });

            // ── New message badge: reload nav area on incoming message ──
            window.Echo.channel(`agency.${agencyId}.chat`)
                .listen('NewMessageReceived', function () {
                    // Only refresh nav badge if NOT currently on the chat page
                    if (!window.location.pathname.startsWith('/chat')) {
                        // Reload just to update the unread count badge in nav
                        // (lightweight — nav is server-rendered)
                        const badge = document.getElementById('nav-msg-badge');
                        if (badge) {
                            const current = parseInt(badge.textContent) || 0;
                            badge.textContent = current + 1;
                            badge.classList.remove('hidden');
                        }
                    }
                });
        });

        </script>
        @endif
        @endauth

        @role('super_admin')
        <div id="admin-notification-toast"
             class="hidden fixed bottom-6 right-6 z-[9999] max-w-sm bg-slate-900 border border-slate-800 text-white rounded-3xl p-6 shadow-2xl transition-all duration-300">
            <div class="flex items-start gap-4">
                <div class="h-10 w-10 bg-red-500/15 text-red-500 rounded-xl flex items-center justify-center shrink-0 border border-red-500/20 text-lg">
                    🔔
                </div>
                <div class="flex-1">
                    <h5 class="font-bold text-sm text-slate-100">Alert Acknowledged</h5>
                    <p id="ant-desc" class="text-xs text-slate-400 mt-1 leading-relaxed"></p>
                    <div class="mt-4 flex gap-2">
                        <form id="ant-deactivate-form" method="POST" action="">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-500 text-white text-[10px] font-black rounded-lg uppercase tracking-wider transition-all">Deactivate Alert</button>
                        </form>
                        <button onclick="document.getElementById('admin-notification-toast').classList.add('hidden')"
                                class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 text-[10px] font-black rounded-lg uppercase tracking-wider transition-all">Dismiss</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof window.Echo === 'undefined') return;

            window.Echo.channel('admin-alerts')
                .listen('AlertAcknowledged', function (e) {
                    const toast = document.getElementById('admin-notification-toast');
                    const desc  = document.getElementById('ant-desc');
                    const form  = document.getElementById('ant-deactivate-form');

                    desc.innerHTML = `<strong>${e.agency_name}</strong> acknowledged alert: <span class="italic">"${e.title}"</span>. You should deactivate this alert now.`;
                    form.action = `/alerts/${e.id}/deactivate`;

                    toast.classList.remove('hidden');
                });
        });
        </script>
        @endrole

        @stack('scripts')
    </body>
</html>
