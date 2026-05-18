<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-extrabold text-xl text-slate-900 tracking-tight leading-tight font-display">🚨 Emergency Alerts Broadcast</h2>
            @auth
            @role('super_admin')
                <a href="{{ route('alerts.create') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-red-600 hover:bg-red-500 text-white text-sm font-bold rounded-xl shadow-lg shadow-red-600/30 hover:shadow-red-500/40 transition-all duration-200">
                    Issue New Broadcast
                </a>
            @endrole
            @endauth
        </div>
    </x-slot>

    {{-- ── Global alert banner injected via WebSocket ── --}}
    <div id="alert-banner"
         class="hidden fixed top-0 inset-x-0 z-50 flex items-start justify-between px-6 py-4 shadow-lg text-white text-sm font-medium">
        <div class="flex items-center gap-3">
            <span id="alert-banner-icon" class="text-2xl"></span>
            <div>
                <p id="alert-banner-title" class="font-bold text-base"></p>
                <p id="alert-banner-desc" class="opacity-90"></p>
            </div>
        </div>
        <button onclick="document.getElementById('alert-banner').classList.add('hidden')"
                class="ml-6 text-white opacity-75 hover:opacity-100 text-lg font-bold">✕</button>
    </div>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl px-5 py-4 text-sm font-semibold">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @forelse($alerts as $alert)
                @php
                    $colors = [
                        'critical' => ['bg' => 'bg-red-50/30',    'border' => 'border-red-200',    'badge' => 'bg-red-100 text-red-800 border border-red-200',    'icon' => '🚨'],
                        'high'     => ['bg' => 'bg-orange-50/30', 'border' => 'border-orange-200', 'badge' => 'bg-orange-100 text-orange-800 border border-orange-200', 'icon' => '🔴'],
                        'medium'   => ['bg' => 'bg-yellow-50/30', 'border' => 'border-yellow-200', 'badge' => 'bg-yellow-100 text-yellow-800 border border-yellow-200', 'icon' => '🟡'],
                        'low'      => ['bg' => 'bg-blue-50/30',   'border' => 'border-blue-200',   'badge' => 'bg-blue-100 text-blue-800 border border-blue-200',   'icon' => '🔵'],
                    ];
                    $c = $colors[$alert->severity] ?? $colors['low'];
                @endphp
                <div class="rounded-2xl border-l-4 border-l-red-600 bg-white border border-slate-200 p-6 shadow-md flex justify-between items-start {{ $c['bg'] }} {{ $c['border'] }} transition-all duration-300 hover:scale-[1.01]">
                    <div class="flex gap-4">
                        <span class="text-3xl mt-0.5">{{ $c['icon'] }}</span>
                        <div>
                            <div class="flex items-center gap-3 mb-2">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $c['badge'] }}">
                                    {{ $alert->severity }}
                                </span>
                                @if(!$alert->is_active)
                                    <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase bg-slate-100 border border-slate-200 text-slate-500">Deactivated</span>
                                @endif
                                <span class="text-xs text-slate-500 font-semibold">{{ $alert->created_at->diffForHumans() }}</span>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 tracking-tight font-display">{{ $alert->title }}</h3>
                            <p class="text-sm text-slate-600 mt-2 leading-relaxed whitespace-pre-line">{{ $alert->description }}</p>
                            @if($alert->lat && $alert->lng)
                                <p class="text-xs text-slate-500 mt-3 flex items-center gap-1">
                                    📍 COORDINATES: <span class="font-mono text-red-700 bg-red-50 px-2 py-0.5 rounded border border-red-200/50">{{ number_format($alert->lat, 4) }}, {{ number_format($alert->lng, 4) }}</span>
                                </p>
                            @endif
                            <p class="text-xs text-slate-500 mt-2 font-medium">Issued by: <span class="text-slate-700 font-bold">{{ $alert->issuer->name ?? 'System' }}</span></p>
                        </div>
                    </div>

                    @auth
                    @role('super_admin')
                        @if($alert->is_active)
                            <form action="{{ route('alerts.deactivate', $alert) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit"
                                        class="text-xs text-slate-600 hover:text-red-600 border border-slate-200 hover:border-red-200 rounded-xl px-3 py-1.5 bg-slate-50 hover:bg-slate-100 transition-all duration-150">
                                    Deactivate
                                </button>
                            </form>
                        @endif
                    @endrole
                    @endauth
                </div>
            @empty
                <div class="bg-white border border-slate-200 rounded-3xl p-12 text-center text-slate-500 max-w-xl mx-auto shadow-md relative overflow-hidden">
                    <div class="relative z-10">
                        <p class="text-5xl mb-4">🛡️</p>
                        <p class="font-bold text-slate-800 text-lg tracking-tight font-display">All Operations Clear</p>
                        <p class="text-slate-500 text-sm mt-1">No active emergency alerts have been broadcasted.</p>
                    </div>
                    <div class="absolute -right-24 -top-24 w-48 h-48 bg-emerald-500/5 rounded-full blur-3xl"></div>
                </div>
            @endforelse

            @if(method_exists($alerts, 'links'))
                <div class="mt-4">{{ $alerts->links() }}</div>
            @endif
        </div>
    </div>


    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        @auth
        @if(Auth::user()->agency_id)
        const agencyId = '{{ Auth::user()->agency_id }}';
        const banner   = document.getElementById('alert-banner');

        if (typeof window.Echo !== 'undefined') {
            window.Echo.channel(`agency.${agencyId}.alerts`)
                .listen('AlertIssued', (e) => {
                    showAlertBanner(e);
                });
        }

        function showAlertBanner(alert) {
            const icons = { critical: '🚨', high: '🔴', medium: '🟡', low: '🔵' };
            const bgMap = {
                critical: 'bg-red-700',
                high:     'bg-orange-600',
                medium:   'bg-yellow-500',
                low:      'bg-blue-600',
            };

            // Strip old color classes and apply new
            banner.className = banner.className
                .replace(/bg-\S+/g, '')
                .trim();
            banner.classList.add(bgMap[alert.severity] || 'bg-red-700');

            document.getElementById('alert-banner-icon').textContent  = icons[alert.severity] || '🚨';
            document.getElementById('alert-banner-title').textContent = alert.title;
            document.getElementById('alert-banner-desc').textContent  = alert.description;

            banner.classList.remove('hidden');

            // Auto-dismiss after 30 s
            setTimeout(() => banner.classList.add('hidden'), 30000);
        }
        @endif
        @endauth
    });
    </script>
    @endpush
</x-app-layout>
