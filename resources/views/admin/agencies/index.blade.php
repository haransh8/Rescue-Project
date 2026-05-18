<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-xl text-slate-900 tracking-tight leading-tight font-display">
            🛡️ {{ __('Pending Agency Approvals') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('status'))
                <div class="mb-6 font-semibold text-sm text-emerald-800 bg-emerald-50 border border-emerald-200 p-4 rounded-2xl">
                    ✅ {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 font-semibold text-sm text-red-800 bg-red-50 border border-red-200 p-4 rounded-2xl">
                    ❌ {{ session('error') }}
                </div>
            @endif

            @if($pendingAgencies->isEmpty())
                <div class="bg-white border border-slate-200 rounded-3xl p-12 text-center text-slate-500 max-w-xl mx-auto shadow-md relative overflow-hidden">
                    <div class="relative z-10">
                        <p class="text-5xl mb-4">✨</p>
                        <p class="font-bold text-slate-800 text-lg tracking-tight font-display">Inbox is Clear</p>
                        <p class="text-slate-500 text-sm mt-1">No pending agency onboarding registrations need review.</p>
                    </div>
                    <div class="absolute -right-24 -top-24 w-48 h-48 bg-indigo-500/5 rounded-full blur-3xl"></div>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($pendingAgencies as $agency)
                        <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden flex flex-col justify-between transition-all duration-300 hover:scale-[1.02]">
                            <div class="p-6">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h3 class="text-lg font-bold text-slate-900 tracking-tight font-display">{{ $agency->name }}</h3>
                                        <span class="inline-flex items-center rounded-full bg-indigo-50 border border-indigo-200 px-2.5 py-0.5 text-xs font-semibold text-indigo-700 mt-1.5 uppercase tracking-wider">
                                            {{ ucfirst($agency->type) }}
                                        </span>
                                    </div>
                                    <span class="inline-flex items-center rounded-full bg-amber-100 border border-amber-200 px-2.5 py-0.5 text-xs font-semibold text-amber-800 uppercase tracking-wider">
                                        Pending
                                    </span>
                                </div>
                                
                                <div class="mt-6 space-y-3 text-xs">
                                    <p class="flex items-center gap-2">
                                        <span class="text-slate-500 uppercase tracking-wider font-bold w-24 shrink-0">Reg No:</span> 
                                        <span class="font-mono text-slate-800 font-semibold">{{ $agency->registration_no }}</span>
                                    </p>
                                    <p class="flex items-start gap-2">
                                        <span class="text-slate-500 uppercase tracking-wider font-bold w-24 shrink-0">Address:</span> 
                                        <span class="text-slate-700 font-semibold">{{ $agency->address }}</span>
                                    </p>
                                    @if($agency->phone)
                                    <p class="flex items-center gap-2">
                                        <span class="text-slate-500 uppercase tracking-wider font-bold w-24 shrink-0">Phone:</span> 
                                        <span class="font-mono text-slate-800 font-semibold">{{ $agency->phone }}</span>
                                    </p>
                                    @endif
                                </div>

                                @if($agency->documents && $agency->documents->isNotEmpty())
                                    <div class="mt-6 pt-6 border-t border-slate-100">
                                        <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Documents:</h4>
                                        <ul class="space-y-2">
                                            @foreach($agency->documents as $doc)
                                                <li>
                                                    <a href="{{ Storage::url($doc->file_path) }}" target="_blank" class="text-red-600 hover:text-red-500 text-xs font-semibold flex items-center gap-1.5">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                                        View Proof of Registration
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="bg-slate-50 px-6 py-4 border-t border-slate-100 flex gap-2">
                                <form method="POST" action="{{ route('admin.agencies.approve', $agency) }}" class="flex-1">
                                    @csrf
                                    <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2.5 bg-emerald-600 hover:bg-emerald-500 border border-transparent rounded-xl font-extrabold text-xs text-white uppercase tracking-wider shadow-lg shadow-emerald-600/20 transition duration-150">
                                        Approve
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.agencies.reject', $agency) }}" class="flex-1">
                                    @csrf
                                    <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2.5 bg-red-600 hover:bg-red-500 border border-transparent rounded-xl font-extrabold text-xs text-white uppercase tracking-wider shadow-lg shadow-red-600/20 transition duration-150">
                                        Reject
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
