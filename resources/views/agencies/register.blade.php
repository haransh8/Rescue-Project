<x-guest-layout maxWidth="sm:max-w-4xl">
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute -top-[10%] -right-[10%] w-[40%] h-[40%] bg-red-500/5 blur-[120px] rounded-full"></div>
        <div class="absolute bottom-[10%] -left-[10%] w-[30%] h-[50%] bg-indigo-500/5 blur-[120px] rounded-full"></div>
    </div>

    <div class="relative z-10">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-12 h-12 bg-red-600 rounded-2xl shadow-lg shadow-red-600/20 mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight font-display">Agency Onboarding</h2>
            <p class="text-slate-500 text-sm mt-1">Register your department to the national rescue network.</p>
        </div>

        <form method="POST" action="{{ route('agency.register') }}" class="space-y-6">
            @csrf

            <!-- User Information Section -->
            <div class="bg-slate-50 border border-slate-200 rounded-3xl p-6 space-y-4">
                <div class="flex items-center gap-2 mb-2">
                    <span class="w-1.5 h-6 bg-red-500 rounded-full"></span>
                    <h3 class="text-lg font-bold text-slate-800">Administrative Account</h3>
                </div>
                
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <x-input-label for="email" :value="__('Official Email')" class="text-slate-700" />
                        <x-text-input id="email" class="block mt-1 w-full bg-white border border-slate-200 text-slate-800 focus:border-red-500 focus:ring-red-500" type="email" name="email" :value="old('email')" required />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="password" :value="__('Password')" class="text-slate-700" />
                        <x-text-input id="password" class="block mt-1 w-full bg-white border border-slate-200 text-slate-800 focus:border-red-500 focus:ring-red-500" type="password" name="password" required />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-slate-700" />
                        <x-text-input id="password_confirmation" class="block mt-1 w-full bg-white border border-slate-200 text-slate-800 focus:border-red-500 focus:ring-red-500" type="password" name="password_confirmation" required />
                    </div>
                </div>
            </div>

            <!-- Agency Information Section -->
            <div class="bg-slate-50 border border-slate-200 rounded-3xl p-6 space-y-4">
                <div class="flex items-center gap-2 mb-2">
                    <span class="w-1.5 h-6 bg-indigo-500 rounded-full"></span>
                    <h3 class="text-lg font-bold text-slate-800">Agency Details</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="agency_name" :value="__('Department Name')" class="text-slate-700" />
                        <x-text-input id="agency_name" class="block mt-1 w-full bg-white border border-slate-200 text-slate-800 focus:border-red-500 focus:ring-red-500" type="text" name="agency_name" :value="old('agency_name')" required />
                        <x-input-error :messages="$errors->get('agency_name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="agency_type" :value="__('Service Type')" class="text-slate-700" />
                        <select id="agency_type" name="agency_type" class="block mt-1 w-full bg-white border border-slate-200 text-slate-800 focus:border-red-500 focus:ring-red-500 rounded-xl py-2.5 px-4 text-sm" required>
                            <option value="" disabled selected>Select service type</option>
                            <option value="fire">Fire Department</option>
                            <option value="police">Police Department</option>
                            <option value="medical">Medical / EMS</option>
                            <option value="rescue">Search & Rescue</option>
                            <option value="civil_defense">Civil Defense</option>
                        </select>
                        <x-input-error :messages="$errors->get('agency_type')" class="mt-2" />
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-4">
                <button type="submit" class="w-full py-4 bg-red-600 text-white font-bold rounded-xl hover:bg-red-700 shadow-lg shadow-red-600/30 transition-all flex items-center justify-center gap-2">
                    Submit Registration
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>

                <div class="text-center">
                    <a class="text-sm text-slate-500 hover:text-slate-800 transition-colors font-medium" href="{{ route('login') }}">
                        Already have an account? <span class="text-red-600 font-semibold">Login here</span>
                    </a>
                </div>
            </div>
        </form>
    </div>
</x-guest-layout>
