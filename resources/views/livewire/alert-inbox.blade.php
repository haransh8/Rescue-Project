<div class="mt-8">
    <div class="flex items-center gap-2 mb-6">
        <span class="w-1.5 h-6 bg-red-600 rounded-full"></span>
        <h3 class="text-xl font-bold text-white tracking-tight">Active Emergency Alerts</h3>
    </div>

    <div class="space-y-4">
        @forelse($alerts as $alert)
            <div class="bg-[#1a1a1c] border {{ $alert->severity === 'critical' ? 'border-red-500/50 bg-red-500/5' : 'border-white/10' }} rounded-2xl p-6 transition-all hover:border-white/20">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-widest {{ $alert->severity === 'critical' ? 'bg-red-600 text-white' : 'bg-orange-500 text-white' }}">
                                {{ $alert->severity }}
                            </span>
                            <span class="text-slate-500 text-[10px] font-bold">{{ $alert->created_at->diffForHumans() }}</span>
                        </div>
                        <h4 class="text-lg font-bold text-white">{{ $alert->title }}</h4>
                        <p class="text-slate-400 text-sm mt-1 leading-relaxed">{{ $alert->description }}</p>
                    </div>

                    <div class="flex-shrink-0">
                        @php
                            $agency = Auth::user()->agency;
                            $availableCount = $agency ? $agency->resources()->where('status', 'available')->get()->sum('quantity') : 0;
                        @endphp

                        @if($availableCount > 0)
                            <button wire:click="acknowledge('{{ $alert->id }}')"
                                    wire:loading.attr="disabled"
                                    class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-bold rounded-xl transition-all shadow-lg shadow-red-600/20 text-sm flex items-center gap-2">
                                <span wire:loading.remove wire:target="acknowledge('{{ $alert->id }}')">Acknowledge Receipt ✓</span>
                                <span wire:loading wire:target="acknowledge('{{ $alert->id }}')">Processing...</span>
                            </button>
                        @else
                            <button onclick="alert('No available resources. Please add resources first.')"
                                    class="px-6 py-3 bg-slate-700 text-slate-400 font-bold rounded-xl text-sm flex items-center gap-2 border border-slate-600 cursor-not-allowed">
                                No Resources Available ⚠
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white/5 border border-dashed border-white/10 rounded-2xl p-12 text-center">
                <p class="text-slate-500 text-sm italic">No active alerts for your sector.</p>
            </div>
        @endforelse
    </div>
</div>
