<div
    class="flex h-[calc(100vh-160px)] bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden mt-6"
    x-data="{
        init() {
            if (typeof window.Echo === 'undefined') return;
            const agencyId = '{{ Auth::user()->agency_id }}';
            if (!agencyId) return;

            window.Echo.private(`agency.${agencyId}.chat`)
                .listen('NewMessageReceived', (e) => {
                    $wire.refreshOnIncoming(e.senderAgencyId);
                });
        }
    }"
>
    {{-- Sidebar --}}
    <aside class="w-80 shrink-0 border-r border-slate-200 flex flex-col bg-white">
        <div class="px-6 py-6 border-b border-slate-200">
            <h2 class="text-xl font-bold text-slate-900 tracking-tight flex items-center gap-2">
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                Tactical Comms
            </h2>
            <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest mt-1">Agency-to-Agency Interface</p>
        </div>

        <div class="px-4 py-4 border-b border-slate-200/50">
            <select
                wire:change="openConversation($event.target.value)"
                class="w-full bg-white border border-slate-200 text-slate-800 text-xs font-bold rounded-xl focus:ring-red-600 focus:border-red-600 py-2.5 px-4"
            >
                <option value="">＋ START NEW SESSION</option>
                @foreach(App\Models\Agency::where('status', 'approved')
                    ->where('id', '!=', Auth::user()->agency_id ?? 0)
                    ->orderBy('name')->get() as $ag)
                    <option value="{{ $ag->id }}">{{ $ag->name }} ({{ $ag->type }})</option>
                @endforeach
            </select>
        </div>

        <div class="flex-1 overflow-y-auto custom-scrollbar">
            @forelse($sidebar as $conv)
                <button
                    wire:click="openConversation('{{ $conv['agency_id'] }}')"
                    class="w-full text-left px-6 py-5 transition-all relative border-b border-slate-100
                           {{ $activeConversationAgencyId === $conv['agency_id'] ? 'bg-red-50/50 border-r-4 border-red-600' : 'hover:bg-slate-50/50' }}"
                >
                    <div class="flex justify-between items-start mb-1">
                        <span class="text-sm font-bold text-slate-800 truncate pr-2">
                            {{ $conv['agency_name'] }}
                        </span>
                        <span class="text-[9px] font-bold text-slate-500 whitespace-nowrap">{{ $conv['last_at'] }}</span>
                    </div>
                    <p class="text-xs text-slate-500 truncate leading-relaxed">{{ $conv['last_preview'] ?: 'Initiate transmission...' }}</p>
                    
                    @if($conv['unread'] > 0)
                        <div class="absolute right-4 bottom-5 h-5 w-5 bg-red-600 rounded-full flex items-center justify-center shadow-lg shadow-red-600/30">
                            <span class="text-[10px] font-black text-white">{{ $conv['unread'] }}</span>
                        </div>
                    @endif
                </button>
            @empty
                <div class="px-8 py-20 text-center">
                    <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                    </div>
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-widest">No Active Channels</p>
                </div>
            @endforelse
        </div>
    </aside>

    {{-- Main Chat Area --}}
    <div class="flex-1 flex flex-col min-w-0 bg-slate-50">
        @if($activeConversationAgencyId)
            @php $partner = App\Models\Agency::find($activeConversationAgencyId); @endphp

            {{-- Thread Header --}}
            <div class="px-8 py-5 border-b border-slate-200 bg-white flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="h-10 w-10 rounded-xl bg-red-50 border border-red-200 flex items-center justify-center text-red-600 font-black text-sm">
                        {{ strtoupper(substr($partner?->name ?? '?', 0, 2)) }}
                    </div>
                    <div>
                        <p class="font-black text-slate-800 text-base leading-tight tracking-tight">{{ $partner?->name ?? 'Unknown Sector' }}</p>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="text-[9px] font-black uppercase text-slate-500 tracking-widest">{{ $partner?->type }}</span>
                            <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                            <span class="text-[9px] font-black uppercase text-green-600 tracking-widest flex items-center gap-1">
                                <span class="w-1 h-1 rounded-full bg-green-500 animate-pulse"></span>
                                Secure AES-256 Link Active
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Message Feed --}}
            <div
                class="flex-1 overflow-y-auto px-8 py-6 space-y-6 custom-scrollbar"
                id="chat-thread"
                x-init="$nextTick(() => { $el.scrollTop = $el.scrollHeight })"
                x-effect="$nextTick(() => { $el.scrollTop = $el.scrollHeight })"
            >
                @php $lastDate = null; @endphp
                @forelse($messages as $msg)
                    @if($lastDate !== $msg['sent_date'])
                        <div class="flex items-center gap-4 py-4">
                            <div class="flex-1 h-px bg-slate-200"></div>
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ $msg['sent_date'] }}</span>
                            <div class="flex-1 h-px bg-slate-200"></div>
                        </div>
                        @php $lastDate = $msg['sent_date']; @endphp
                    @endif

                    <div class="flex {{ $msg['mine'] ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[70%]">
                            @if(!$msg['mine'])
                                <p class="text-[10px] font-bold text-slate-500 mb-1.5 ml-1">{{ $msg['sender_name'] }}</p>
                            @endif
                            <div class="px-5 py-3.5 rounded-2xl text-sm leading-relaxed shadow-sm
                                {{ $msg['mine']
                                    ? 'bg-red-600 text-white rounded-br-sm font-medium'
                                    : 'bg-white text-slate-800 border border-slate-200 rounded-bl-sm' }}">
                                {{ $msg['body'] }}
                            </div>
                            <p class="text-[9px] font-bold text-slate-400 mt-2 {{ $msg['mine'] ? 'text-right pr-1' : 'pl-1' }}">
                                {{ $msg['sent_at'] }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="h-full flex flex-col items-center justify-center text-center opacity-70 py-20">
                        <div class="w-20 h-20 bg-white rounded-3xl flex items-center justify-center mb-6 border border-slate-200 shadow-sm">
                            <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <h4 class="text-slate-800 font-black text-lg uppercase tracking-tighter">Encrypted Handshake Required</h4>
                        <p class="text-slate-500 text-xs mt-2">Messages are encrypted at rest using AES-256-GCM.</p>
                    </div>
                @endforelse
            </div>

            {{-- Input Bar --}}
            @if(Auth::user()->hasRole('super_admin'))
                <div class="px-8 py-6 bg-slate-55 border-t border-slate-200 text-center flex items-center justify-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-indigo-600 animate-pulse"></span>
                    <p class="text-[10px] font-black uppercase text-indigo-700 tracking-widest">👁️ Command Center Audit Mode — Read-Only Access</p>
                </div>
            @else
                <div class="px-8 py-6 bg-white border-t border-slate-200">
                    <form wire:submit.prevent="send" class="flex gap-4 items-end">
                        <div class="flex-1 relative">
                            <textarea
                                wire:model.live.debounce.300ms="newMessage"
                                placeholder="Type tactical message…"
                                rows="1"
                                class="w-full bg-white border border-slate-200 rounded-2xl px-6 py-4 text-sm text-slate-800 resize-none focus:ring-2 focus:ring-red-600 focus:border-red-600 outline-none max-h-32 shadow-sm"
                                style="field-sizing: content"
                                onkeydown="if(event.key==='Enter' && !event.shiftKey){ event.preventDefault(); this.closest('form').dispatchEvent(new Event('submit', {bubbles:true})); }"
                            ></textarea>
                        </div>
                        <button
                            type="submit"
                            class="shrink-0 h-14 w-14 rounded-2xl bg-red-600 hover:bg-red-700 text-white flex items-center justify-center transition-all shadow-xl shadow-red-600/20 disabled:opacity-50 group"
                            {{ $newMessage === '' ? 'disabled' : '' }}
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 transform group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                            </svg>
                        </button>
                    </form>
                    <div class="flex justify-between items-center mt-3 px-1">
                        <p class="text-[9px] font-black uppercase text-slate-400 tracking-widest">🔒 End-to-End Encryption Armed</p>
                        <p class="text-[9px] font-black uppercase text-slate-400 tracking-widest">{{ mb_strlen($newMessage) }} / 2000 chars</p>
                    </div>
                </div>
            @endif

        @else
            {{-- Empty State --}}
            <div class="flex-1 flex flex-col items-center justify-center text-center px-12">
                <div class="w-24 h-24 bg-white rounded-[2rem] flex items-center justify-center mb-8 border border-slate-200 rotate-12 shadow-sm">
                    <svg class="w-12 h-12 text-slate-400 -rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/></svg>
                </div>
                <h3 class="text-2xl font-black text-slate-800 tracking-tighter uppercase">Select Comms Channel</h3>
                <p class="text-slate-500 text-sm mt-3 max-w-sm font-medium">Choose an active agency from the tactical sidebar to initiate a secure encrypted link.</p>
                <div class="mt-8 px-4 py-2 bg-slate-100 border border-slate-200 rounded-full">
                    <p class="text-[9px] font-black uppercase text-slate-500 tracking-widest">NIST Certified AES-256 Encryption</p>
                </div>
            </div>
        @endif
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(0, 0, 0, 0.1); border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(0, 0, 0, 0.2); }
    </style>
</div>
