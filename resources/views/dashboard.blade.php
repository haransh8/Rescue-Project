@php use Illuminate\Support\Facades\Auth; @endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-xl text-slate-900 tracking-tight leading-tight font-display">
            🛡️ {{ __('Command Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            {{-- Welcome Section --}}
            <div class="bg-white border border-slate-200 rounded-3xl p-8 shadow-xl relative overflow-hidden">
                <div class="relative z-10">
                    <h2 class="text-3xl font-black text-slate-800 tracking-tighter uppercase">Agency Dashboard</h2>
                    <p class="text-slate-500 font-medium mt-1">Logged in as <span class="text-indigo-600 font-bold">{{ Auth::user()->name }}</span> · {{ Auth::user()->agency?->name ?? 'System Administrator' }}</p>
                </div>
                <div class="absolute -right-12 -top-12 w-48 h-48 bg-indigo-500/5 rounded-full blur-3xl"></div>
            </div>

            @if(Auth::user()->agency_id)
                <livewire:alert-inbox />
                <div class="w-full">
                    <livewire:agency-resources />
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
