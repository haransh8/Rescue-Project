<x-app-layout>
    <div class="py-8 bg-[#F4F6F8] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            {{-- Header Section --}}
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white p-6 rounded-[6px] border border-[#DDE3EA] relative overflow-hidden">
                <div class="relative z-10">
                    <div class="flex items-center gap-3 mb-1">
                        <div class="h-10 w-10 bg-[#C0392B] rounded-[6px] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </div>
                        <h2 class="text-3xl font-extrabold text-[#2C3E50] tracking-wider font-display uppercase">Command Center</h2>
                    </div>
                    <p class="text-[#6B7C93] font-medium text-sm">Real-time disaster response coordination and agency analytics.</p>
                </div>
                
                <div class="flex flex-wrap gap-3 relative z-10">
                    <a href="{{ route('alerts.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#C0392B] hover:bg-[#A93226] text-white text-xs font-bold rounded-[6px] transition-all font-display uppercase tracking-wider border-0 shadow-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        Issue Alert
                    </a>

                    <a href="{{ route('admin.management.agencies') }}" class="inline-flex items-center gap-2 px-5 py-2.5 border border-[#2C3E50] text-[#2C3E50] hover:bg-[#2C3E50] hover:text-white text-xs font-bold rounded-[6px] transition-all font-display uppercase tracking-wider">
                        Agency Network
                    </a>
                    <a href="{{ route('admin.agencies.index') }}" class="relative inline-flex items-center gap-2 px-5 py-2.5 border border-[#2C3E50] text-[#2C3E50] hover:bg-[#2C3E50] hover:text-white text-xs font-bold rounded-[6px] transition-all font-display uppercase tracking-wider">
                        Pending Approvals
                        @if($pendingCount > 0)
                            <span class="flex h-4 w-4 items-center justify-center bg-[#C0392B] text-white text-[9px] font-black rounded-full ml-1">{{ $pendingCount }}</span>
                        @endif
                    </a>
                </div>
            </div>

            {{-- ── KPI Stat Strip (4 Metric Cards) ── --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $kpiItems = [
                        [
                            'label' => 'Total Agencies',
                            'value' => $totalAgencies,
                            'borderColor' => 'border-l-[#2C3E50]', // dark slate
                            'icon'  => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
                            'url'   => route('admin.management.agencies')
                        ],
                        [
                            'label' => 'Approved Units',
                            'value' => $approvedCount,
                            'borderColor' => 'border-l-[#2E7D32]', // green
                            'icon'  => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
                            'url'   => route('admin.management.agencies')
                        ],
                        [
                            'label' => 'Active Alerts',
                            'value' => $alertsBySeverity->sum('active'),
                            'borderColor' => 'border-l-[#C0392B]', // rescue red
                            'icon'  => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 15c-.77 1.333.192 3 1.732 3z',
                            'url'   => route('alerts.index')
                        ],
                        [
                            'label' => 'Pending Queue',
                            'value' => $pendingCount,
                            'borderColor' => 'border-l-[#E67E22]', // amber
                            'icon'  => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
                            'url'   => route('admin.agencies.index')
                        ],
                    ];
                @endphp
                @foreach($kpiItems as $item)
                <a href="{{ $item['url'] }}" class="bg-white p-6 rounded-[6px] border border-[#DDE3EA] border-l-4 {{ $item['borderColor'] }} hover:border-[#6B7C93] hover:border-l-4 transition-all duration-200 relative overflow-hidden group block shadow-none">
                    <div class="absolute -right-4 -bottom-4 opacity-[0.03] group-hover:opacity-[0.06] transition-opacity text-slate-400">
                        <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="{{ $item['icon'] }}"/></svg>
                    </div>
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[10px] font-bold text-[#6B7C93] uppercase tracking-wider mb-1 font-display">{{ $item['label'] }}</p>
                            <h4 class="text-3xl font-black text-[#1C2833] tracking-tight">{{ $item['value'] }}</h4>
                        </div>
                        <div class="h-10 w-10 bg-[#F4F6F8] rounded-[6px] border border-[#DDE3EA] flex items-center justify-center text-[#2C3E50] shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/></svg>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

            {{-- ── 2-Column Split: Activity Timeline vs Agency Status list ── --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Left Column (65%): Recent activity feed as a vertical timeline -->
                <div class="lg:col-span-8 glass-card p-6">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-[#2C3E50] mb-6 font-display border-b border-[#DDE3EA] pb-3 flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#C0392B]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Recent Activity Feed
                    </h3>
                    
                    <div class="relative border-l-2 border-[#DDE3EA] ml-3 pl-6 space-y-6">
                        @forelse($recentAlerts as $alert)
                        <div class="relative">
                            <!-- Dot marker -->
                            <span class="absolute -left-[31px] top-1 flex h-3.5 w-3.5 items-center justify-center rounded-full bg-white border-2 {{ $alert->is_active ? 'border-[#C0392B]' : 'border-[#6B7C93]' }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $alert->is_active ? 'bg-[#C0392B]' : 'bg-[#6B7C93]' }}"></span>
                            </span>
                            
                            <div>
                                <div class="flex items-center gap-2 mb-1 flex-wrap">
                                    <h4 class="text-sm font-bold text-[#1C2833]">{{ $alert->title }}</h4>
                                    <span class="px-2 py-0.5 rounded-[4px] text-[8px] font-bold uppercase tracking-wider {{ $alert->severity === 'critical' ? 'bg-[#FFEBEE] text-[#C62828] border border-[#EF9A9A]' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                                        {{ $alert->severity }}
                                    </span>
                                </div>
                                <p class="text-xs text-[#6B7C93] mt-1">{{ $alert->description }}</p>
                                <p class="text-[10px] text-[#6B7C93]/70 font-semibold uppercase tracking-wider mt-1.5 font-display">
                                    {{ $alert->created_at->diffForHumans() }} &nbsp;·&nbsp; ISSUED BY: {{ $alert->issuer->name ?? 'System Coordinator' }}
                                </p>
                            </div>
                        </div>
                        @empty
                        <div class="p-4 text-center text-[#6B7C93] font-medium italic">No active incidents reported.</div>
                        @endforelse
                    </div>
                </div>

                <!-- Right Column (35%): Agency list with colored status dots -->
                <div class="lg:col-span-4 glass-card p-6">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-[#2C3E50] mb-6 font-display border-b border-[#DDE3EA] pb-3 flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#C0392B]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        Agency Network List
                    </h3>
                    
                    <div class="space-y-3 max-h-[400px] overflow-y-auto pr-1">
                        @foreach($agencies as $a)
                        <div class="flex items-center justify-between p-3 bg-[#F4F6F8] rounded-[6px] border border-[#DDE3EA]">
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-[#1C2833] truncate">{{ $a['name'] }}</p>
                                <p class="text-[9px] text-[#6B7C93] uppercase font-semibold mt-0.5 font-display">{{ $a['type'] }}</p>
                            </div>
                            
                            <div class="flex items-center gap-2">
                                @php
                                    $statusLabel = 'Active';
                                    $badgeClass = 'bg-[#E8F5E9] text-[#2E7D32] border-[#A5D6A7]';
                                    if ($a['utilization'] > 80) {
                                        $statusLabel = 'Deployed';
                                        $badgeClass = 'bg-[#FFF3E0] text-[#E65100] border-[#FFCC80]';
                                    } elseif ($a['utilization'] < 20) {
                                        $statusLabel = 'Pending';
                                        $badgeClass = 'bg-[#FFF8E1] text-[#F57F17] border-[#FFE082]';
                                    }
                                @endphp
                                <span class="px-2 py-0.5 rounded-[4px] text-[8px] font-bold uppercase tracking-wider border {{ $badgeClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- ── Charts Grid ── --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                {{-- Agencies by type --}}
                <div class="glass-card p-6">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-[#2C3E50] mb-6 flex items-center gap-2 font-display border-b border-[#DDE3EA] pb-3">
                        <span class="h-2.5 w-2.5 bg-[#2C3E50] rounded-[4px]"></span>
                        Agency Distribution
                    </h3>
                    <div class="relative h-[260px]">
                        <canvas id="agencyTypeChart"></canvas>
                    </div>
                </div>

                {{-- Resource utilization --}}
                <div class="glass-card p-6">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-[#2C3E50] mb-6 flex items-center gap-2 font-display border-b border-[#DDE3EA] pb-3">
                        <span class="h-2.5 w-2.5 bg-[#C0392B] rounded-[4px]"></span>
                        Resource Utilization
                    </h3>
                    <div class="relative h-[260px]">
                        <canvas id="resourceChart"></canvas>
                    </div>
                </div>
            </div>

            {{-- ── Tactical Alternate-Row Agency Status Table ── --}}
            <div class="glass-card overflow-hidden">
                <div class="p-6 border-b border-[#DDE3EA] bg-[#F4F6F8]">
                    <h3 class="text-base font-bold text-[#1C2833] font-display uppercase tracking-wider">Agency Network Status</h3>
                    <p class="text-xs text-[#6B7C93] font-medium">Monitoring {{ count($agencies) }} approved emergency response units.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#2C3E50] text-white text-[10px] font-bold uppercase tracking-widest font-display">
                                <th class="px-8 py-3.5 border-b border-[#DDE3EA]">Unit Name</th>
                                <th class="px-8 py-3.5 border-b border-[#DDE3EA]">Specialization</th>
                                <th class="px-8 py-3.5 border-b border-[#DDE3EA]">Inventory</th>
                                <th class="px-8 py-3.5 border-b border-[#DDE3EA]">Deployment Status</th>
                                <th class="px-8 py-3.5 text-right border-b border-[#DDE3EA]">Operational Load</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($agencies as $index => $a)
                            <tr class="{{ $index % 2 === 0 ? 'bg-white' : 'bg-[#F4F6F8]' }} hover:bg-[#C0392B]/5 transition-colors">
                                <td class="px-8 py-4 border-b border-[#DDE3EA]/60">
                                    <p class="text-xs font-bold text-[#1C2833]">{{ $a['name'] }}</p>
                                    <p class="text-[9px] text-[#6B7C93] font-mono mt-0.5">ID: {{ substr($a['id'], -8) }}</p>
                                </td>
                                <td class="px-8 py-4 border-b border-[#DDE3EA]/60">
                                    <span class="px-2.5 py-0.5 bg-[#E8F5E9] text-[#2E7D32] border border-[#A5D6A7] rounded-[4px] text-[8px] font-bold uppercase tracking-wider font-display">{{ $a['type'] }}</span>
                                </td>
                                <td class="px-8 py-4 border-b border-[#DDE3EA]/60">
                                    <p class="text-xs font-bold text-[#1C2833]">{{ $a['resources'] }}</p>
                                    <p class="text-[8px] text-[#6B7C93] font-bold uppercase tracking-wider">Total Units</p>
                                </td>
                                <td class="px-8 py-4 border-b border-[#DDE3EA]/60">
                                    <div class="flex gap-4">
                                        <div class="text-center">
                                            <span class="block text-xs font-bold text-emerald-600">{{ $a['available'] }}</span>
                                            <span class="text-[8px] text-[#6B7C93] font-bold uppercase">Avail</span>
                                        </div>
                                        <div class="text-center border-l border-[#DDE3EA] pl-4">
                                            <span class="block text-xs font-bold text-[#E67E22]">{{ $a['deployed'] }}</span>
                                            <span class="text-[8px] text-[#6B7C93] font-bold uppercase">Depl</span>
                                        </div>
                                        <div class="text-center border-l border-[#DDE3EA] pl-4">
                                            <span class="block text-xs font-bold text-red-600">{{ $a['maintenance'] }}</span>
                                            <span class="text-[8px] text-[#6B7C93] font-bold uppercase">Maint</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-4 text-right border-b border-[#DDE3EA]/60">
                                    <div class="flex flex-col items-end gap-1">
                                        <div class="w-24 bg-[#DDE3EA] rounded-full h-1 overflow-hidden">
                                            <div class="h-full rounded-full transition-all duration-1000 {{ $a['utilization'] > 80 ? 'bg-[#C0392B]' : ($a['utilization'] > 40 ? 'bg-[#E67E22]' : 'bg-emerald-500') }}"
                                                 style="width: {{ $a['utilization'] }}%"></div>
                                        </div>
                                        <span class="text-xs font-bold text-[#1C2833]">{{ $a['utilization'] }}%</span>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        body { font-family: 'DM Sans', 'Inter', sans-serif; }
    </style>
    @endpush

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        Chart.defaults.font.family = "'DM Sans', sans-serif";
        Chart.defaults.color = '#6B7C93';
        
        const palette = ['#2C3E50', '#C0392B', '#E67E22', '#16a34a', '#2980b9', '#8e44ad'];

        // ── Agencies by type (Doughnut) ──────────────────────────────────
        const agencyTypeData = @json($agenciesByType);
        new Chart(document.getElementById('agencyTypeChart'), {
            type: 'doughnut',
            data: {
                labels: Object.keys(agencyTypeData).map(k => k.charAt(0).toUpperCase() + k.slice(1)),
                datasets: [{ 
                    data: Object.values(agencyTypeData), 
                    backgroundColor: palette, 
                    borderWidth: 0,
                    hoverOffset: 12
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false, 
                cutout: '70%',
                plugins: { 
                    legend: { position: 'bottom', labels: { usePointStyle: true, padding: 15, color: '#6B7C93', font: { weight: 'bold', size: 9 } } } 
                } 
            }
        });

        // ── Resource utilization (Stacked Bar) ──────────────────────────
        const utilData = @json($resourceUtilization);
        const agencyTypes  = Object.keys(utilData);
        const statuses     = ['available', 'deployed', 'maintenance'];
        const statusColors = { available: '#2E7D32', deployed: '#E67E22', maintenance: '#C0392B' };

        new Chart(document.getElementById('resourceChart'), {
            type: 'bar',
            data: {
                labels: agencyTypes.map(t => t.charAt(0).toUpperCase() + t.slice(1)),
                datasets: statuses.map(status => ({
                    label: status.charAt(0).toUpperCase() + status.slice(1),
                    data: agencyTypes.map(t => utilData[t]?.[status] ?? 0),
                    backgroundColor: statusColors[status],
                    borderRadius: 4,
                    barThickness: 16,
                }))
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                scales: { 
                    x: { stacked: true, grid: { display: false }, ticks: { color: '#6B7C93' } }, 
                    y: { stacked: true, beginAtZero: true, grid: { color: '#E5E7EB' }, ticks: { color: '#6B7C93' } } 
                },
                plugins: { legend: { position: 'top', labels: { usePointStyle: true, color: '#6B7C93', font: { weight: 'bold' } } } }
            }
        });
    });
    </script>
    @endpush
</x-app-layout>
