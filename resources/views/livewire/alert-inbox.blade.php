<div class="mt-8">
    <div class="flex items-center gap-3 mb-8">
        <span class="w-2 h-8 bg-indigo-600 rounded-full"></span>
        <h3 class="text-2xl font-black text-slate-800 tracking-tight font-display uppercase">Active Emergency Incidents</h3>
    </div>

    <div class="space-y-8">
        @forelse($alerts as $alert)
            @php
                $agency = Auth::user()->agency;
                $assignment = collect($alert->agency_assignments ?? [])->firstWhere('agency_id', $agency?->id);
                $assignmentArray = (array)$assignment;
                $currentStep = !empty($assignmentArray) ? ($assignmentArray['step'] ?? 1) : 1;
                $assignedResources = !empty($assignmentArray) && isset($assignmentArray['assigned_resources']) ? (array)$assignmentArray['assigned_resources'] : [];
                $availableResources = $agency ? $agency->resources->where('status', 'available') : collect();
            @endphp

            <div class="bg-white border border-slate-200 rounded-3xl p-8 shadow-lg transition-all hover:shadow-xl relative overflow-hidden">
                {{-- Decorative top border --}}
                <div class="absolute top-0 inset-x-0 h-1.5 {{ $alert->severity === 'critical' ? 'bg-red-500' : 'bg-orange-500' }}"></div>

                {{-- Incident Header --}}
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 pb-6 border-b border-slate-100">
                    <div>
                        <div class="flex items-center gap-3 mb-2">
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest {{ $alert->severity === 'critical' ? 'bg-red-100 text-red-700 border border-red-200' : 'bg-orange-100 text-orange-700 border border-orange-200' }}">
                                {{ $alert->severity }} Urgency
                            </span>
                            <span class="text-slate-400 text-xs font-bold">{{ $alert->created_at->diffForHumans() }}</span>
                        </div>
                        <h4 class="text-xl font-extrabold text-slate-800 font-display">{{ $alert->title }}</h4>
                        <p class="text-slate-500 text-sm mt-1 leading-relaxed">{{ $alert->description }}</p>
                    </div>

                    <div class="flex-shrink-0 bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3 text-right">
                        <span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Incident ID</span>
                        <span class="font-mono text-xs font-bold text-slate-700">#SOS-{{ strtoupper(substr($alert->id, -8)) }}</span>
                    </div>
                </div>

                {{-- 10-Step Timeline Workflow Stepper --}}
                <div class="mt-8">
                    <h5 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6 font-display">Operational Response Lifecycle</h5>
                    
                    {{-- Error Message Display --}}
                    @if (isset($errorMessages[$alert->id]))
                        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-2xl text-red-700 text-xs font-bold flex items-center gap-3">
                            <span>⚠️</span>
                            <span>{{ $errorMessages[$alert->id] }}</span>
                        </div>
                    @endif

                    <div class="relative pl-8 space-y-8 before:absolute before:left-3 before:top-2 before:bottom-2 before:w-[2px] before:bg-slate-200">
                        
                        {{-- Step 1: Emergency Created --}}
                        <div class="relative">
                            <div class="absolute -left-8 top-1.5 flex items-center justify-center w-6.5 h-6.5 rounded-full {{ $currentStep > 1 ? 'bg-emerald-500 text-white' : ($currentStep == 1 ? 'bg-indigo-600 ring-4 ring-indigo-100 animate-pulse' : 'bg-slate-200') }} z-10">
                                @if($currentStep > 1) <span class="text-[10px] font-bold">✓</span> @else <span class="w-2 h-2 bg-white rounded-full"></span> @endif
                            </div>
                            <div>
                                <h6 class="text-sm font-extrabold {{ $currentStep == 1 ? 'text-indigo-600' : 'text-slate-800' }}">1. Emergency Created</h6>
                                <p class="text-xs text-slate-500 mt-0.5">A new incident SOS dispatch has been registered under high priority.</p>
                                @if($currentStep == 1)
                                    <div class="mt-4">
                                        <button wire:click="acceptIncident('{{ $alert->id }}')" 
                                                class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold rounded-xl transition-all shadow-md shadow-indigo-200">
                                            Acknowledge & Accept Incident
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Step 2: Agency Accepts Incident --}}
                        <div class="relative">
                            <div class="absolute -left-8 top-1.5 flex items-center justify-center w-6.5 h-6.5 rounded-full {{ $currentStep > 2 ? 'bg-emerald-500 text-white' : ($currentStep == 2 ? 'bg-indigo-600 ring-4 ring-indigo-100 animate-pulse' : 'bg-slate-200') }} z-10">
                                @if($currentStep > 2) <span class="text-[10px] font-bold">✓</span> @else <span class="w-2 h-2 bg-white rounded-full"></span> @endif
                            </div>
                            <div>
                                <h6 class="text-sm font-extrabold {{ $currentStep == 2 ? 'text-indigo-600' : 'text-slate-800' }}">2. Agency Accepts Incident</h6>
                                <p class="text-xs text-slate-500 mt-0.5">Confirm control of the response dispatch at local station headquarters.</p>
                                @if($currentStep == 2)
                                    <div class="mt-4">
                                        <button wire:click="openResourceAssignment('{{ $alert->id }}')" 
                                                class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold rounded-xl transition-all shadow-md shadow-indigo-200">
                                            Open Resource Assignment Panel
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Step 3: Open Resource Assignment --}}
                        <div class="relative">
                            <div class="absolute -left-8 top-1.5 flex items-center justify-center w-6.5 h-6.5 rounded-full {{ $currentStep > 3 ? 'bg-emerald-500 text-white' : ($currentStep == 3 ? 'bg-indigo-600 ring-4 ring-indigo-100 animate-pulse' : 'bg-slate-200') }} z-10">
                                @if($currentStep > 3) <span class="text-[10px] font-bold">✓</span> @else <span class="w-2 h-2 bg-white rounded-full"></span> @endif
                            </div>
                            <div>
                                <h6 class="text-sm font-extrabold {{ $currentStep == 3 ? 'text-indigo-600' : 'text-slate-800' }}">3. Open Resource Assignment</h6>
                                <p class="text-xs text-slate-500 mt-0.5">Prepare unit allocations card for vehicles, equipment, and field personnel.</p>
                                @if($currentStep == 3)
                                    <div class="mt-4">
                                        <button wire:click="checkInventory('{{ $alert->id }}')" 
                                                class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold rounded-xl transition-all shadow-md shadow-indigo-200">
                                            Verify Inventory Readiness
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Step 4: Check Inventory --}}
                        <div class="relative">
                            <div class="absolute -left-8 top-1.5 flex items-center justify-center w-6.5 h-6.5 rounded-full {{ $currentStep > 4 ? 'bg-emerald-500 text-white' : ($currentStep == 4 ? 'bg-indigo-600 ring-4 ring-indigo-100 animate-pulse' : 'bg-slate-200') }} z-10">
                                @if($currentStep > 4) <span class="text-[10px] font-bold">✓</span> @else <span class="w-2 h-2 bg-white rounded-full"></span> @endif
                            </div>
                            <div>
                                <h6 class="text-sm font-extrabold {{ $currentStep == 4 ? 'text-indigo-600' : 'text-slate-800' }}">4. Check Inventory</h6>
                                <p class="text-xs text-slate-500 mt-0.5">Automated validation of available stock levels in station storage.</p>
                                
                                @if($currentStep == 4)
                                    <div class="mt-4 bg-slate-50 border border-slate-200 rounded-2xl p-4 max-w-xl">
                                        <div class="text-xs font-black text-slate-400 uppercase tracking-widest mb-3">Inventory Audit Status</div>
                                        <div class="space-y-2">
                                            @forelse($availableResources as $res)
                                                <div class="flex items-center justify-between text-xs">
                                                    <span class="font-bold text-slate-700">{{ $res->name }} <span class="text-slate-400 font-normal">({{ ucfirst($res->type) }})</span></span>
                                                    <span class="px-2 py-0.5 rounded font-black {{ $res->quantity > 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200' }}">
                                                        {{ $res->quantity }} units available
                                                    </span>
                                                </div>
                                            @empty
                                                <div class="text-xs italic text-red-500">No resources available. Add inventory resources in the panel below.</div>
                                            @endforelse
                                        </div>

                                        @if($availableResources->where('quantity', '>', 0)->count() > 0)
                                            <button wire:click="proceedToAllocation('{{ $alert->id }}')" 
                                                    class="mt-4 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold rounded-xl transition-all">
                                                Confirm Stock & Proceed to Allocation
                                            </button>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Step 5: Assign Resources --}}
                        <div class="relative">
                            <div class="absolute -left-8 top-1.5 flex items-center justify-center w-6.5 h-6.5 rounded-full {{ $currentStep > 5 ? 'bg-emerald-500 text-white' : ($currentStep == 5 ? 'bg-indigo-600 ring-4 ring-indigo-100 animate-pulse' : 'bg-slate-200') }} z-10">
                                @if($currentStep > 5) <span class="text-[10px] font-bold">✓</span> @else <span class="w-2 h-2 bg-white rounded-full"></span> @endif
                            </div>
                            <div>
                                <h6 class="text-sm font-extrabold {{ $currentStep == 5 ? 'text-indigo-600' : 'text-slate-800' }}">5. Assign Resources</h6>
                                <p class="text-xs text-slate-500 mt-0.5">Select responder quantities and specific vehicles to lock for dispatch.</p>
                                
                                @if($currentStep == 5)
                                    <div class="mt-4 bg-slate-50 border border-slate-200 rounded-2xl p-5 max-w-xl">
                                        <div class="text-xs font-black text-slate-400 uppercase tracking-widest mb-3">Resource Allocation Card</div>
                                        <div class="space-y-4">
                                            @foreach($availableResources->where('quantity', '>', 0) as $res)
                                                <div class="flex items-center justify-between gap-4 p-3 bg-white border border-slate-200 rounded-xl">
                                                    <div>
                                                        <span class="block text-xs font-bold text-slate-800">{{ $res->name }}</span>
                                                        <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">{{ $res->type }} · Stock: {{ $res->quantity }}</span>
                                                    </div>
                                                    <div class="flex items-center gap-2">
                                                        <input type="number" 
                                                               min="0" 
                                                               max="{{ $res->quantity }}" 
                                                               wire:model.defer="selectedResources.{{ $alert->id }}.{{ $res->id }}"
                                                               placeholder="0" 
                                                               class="w-16 px-2.5 py-1.5 text-xs text-center border border-slate-200 rounded-lg text-slate-700 font-bold focus:ring-indigo-500 focus:border-indigo-500" />
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>

                                        <button wire:click="assignResources('{{ $alert->id }}')" 
                                                class="mt-4 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold rounded-xl transition-all">
                                            Confirm Resource Allocation List
                                        </button>
                                    </div>
                                @endif

                                @if($currentStep > 5 && count($assignedResources) > 0)
                                    <div class="mt-2 flex flex-wrap gap-2">
                                        @foreach($assignedResources as $assigned)
                                            <span class="px-2.5 py-1 bg-indigo-50 border border-indigo-100 rounded-lg text-[10px] font-bold text-indigo-700">
                                                {{ $assigned['quantity'] }}x {{ $assigned['name'] }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Step 6: Deduct Inventory --}}
                        <div class="relative">
                            <div class="absolute -left-8 top-1.5 flex items-center justify-center w-6.5 h-6.5 rounded-full {{ $currentStep > 6 ? 'bg-emerald-500 text-white' : ($currentStep == 6 ? 'bg-indigo-600 ring-4 ring-indigo-100 animate-pulse' : 'bg-slate-200') }} z-10">
                                @if($currentStep > 6) <span class="text-[10px] font-bold">✓</span> @else <span class="w-2 h-2 bg-white rounded-full"></span> @endif
                            </div>
                            <div>
                                <h6 class="text-sm font-extrabold {{ $currentStep == 6 ? 'text-indigo-600' : 'text-slate-800' }}">6. Deduct Inventory</h6>
                                <p class="text-xs text-slate-500 mt-0.5">Deduct selected resource units from station stock to lock deployment.</p>
                                @if($currentStep == 6)
                                    <div class="mt-4">
                                        <button wire:click="deductInventory('{{ $alert->id }}')" 
                                                class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold rounded-xl transition-all shadow-md shadow-indigo-200">
                                            Execute Inventory Deduction
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Step 7: Dispatch Teams --}}
                        <div class="relative">
                            <div class="absolute -left-8 top-1.5 flex items-center justify-center w-6.5 h-6.5 rounded-full {{ $currentStep > 7 ? 'bg-emerald-500 text-white' : ($currentStep == 7 ? 'bg-indigo-600 ring-4 ring-indigo-100 animate-pulse' : 'bg-slate-200') }} z-10">
                                @if($currentStep > 7) <span class="text-[10px] font-bold">✓</span> @else <span class="w-2 h-2 bg-white rounded-full"></span> @endif
                            </div>
                            <div>
                                <h6 class="text-sm font-extrabold {{ $currentStep == 7 ? 'text-indigo-600' : 'text-slate-800' }}">7. Dispatch Teams</h6>
                                <p class="text-xs text-slate-500 mt-0.5">Launch responder vehicles and field teams to incident scene.</p>
                                @if($currentStep == 7)
                                    <div class="mt-4">
                                        <button wire:click="dispatchTeams('{{ $alert->id }}')" 
                                                class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold rounded-xl transition-all shadow-md shadow-indigo-200">
                                            Dispatch Teams & Start Operations
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Step 8: Resolve Incident --}}
                        <div class="relative">
                            <div class="absolute -left-8 top-1.5 flex items-center justify-center w-6.5 h-6.5 rounded-full {{ $currentStep > 8 ? 'bg-emerald-500 text-white' : ($currentStep == 8 ? 'bg-indigo-600 ring-4 ring-indigo-100 animate-pulse' : 'bg-slate-200') }} z-10">
                                @if($currentStep > 8) <span class="text-[10px] font-bold">✓</span> @else <span class="w-2 h-2 bg-white rounded-full"></span> @endif
                            </div>
                            <div>
                                <h6 class="text-sm font-extrabold {{ $currentStep == 8 ? 'text-indigo-600' : 'text-slate-800' }}">8. Resolve Incident</h6>
                                <p class="text-xs text-slate-500 mt-0.5">Mitigate emergency coordinates and declare operational control.</p>
                                @if($currentStep == 8)
                                    <div class="mt-4">
                                        <button wire:click="resolveIncident('{{ $alert->id }}')" 
                                                class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold rounded-xl transition-all shadow-md shadow-indigo-200">
                                            Mark Incident as Resolved
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Step 9: Return Resources --}}
                        <div class="relative">
                            <div class="absolute -left-8 top-1.5 flex items-center justify-center w-6.5 h-6.5 rounded-full {{ $currentStep > 9 ? 'bg-emerald-500 text-white' : ($currentStep == 9 ? 'bg-indigo-600 ring-4 ring-indigo-100 animate-pulse' : 'bg-slate-200') }} z-10">
                                @if($currentStep > 9) <span class="text-[10px] font-bold">✓</span> @else <span class="w-2 h-2 bg-white rounded-full"></span> @endif
                            </div>
                            <div>
                                <h6 class="text-sm font-extrabold {{ $currentStep == 9 ? 'text-indigo-600' : 'text-slate-800' }}">9. Return Resources</h6>
                                <p class="text-xs text-slate-500 mt-0.5">Recall deployed responder vehicles and personnel to base.</p>
                                @if($currentStep == 9)
                                    <div class="mt-4">
                                        <button wire:click="returnResources('{{ $alert->id }}')" 
                                                class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold rounded-xl transition-all shadow-md shadow-indigo-200">
                                            Initiate Return to HQ
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Step 10: Restore Inventory --}}
                        <div class="relative">
                            <div class="absolute -left-8 top-1.5 flex items-center justify-center w-6.5 h-6.5 rounded-full {{ $currentStep > 10 ? 'bg-emerald-500 text-white' : ($currentStep == 10 ? 'bg-indigo-600 ring-4 ring-indigo-100 animate-pulse' : 'bg-slate-200') }} z-10">
                                @if($currentStep >= 10) <span class="text-[10px] font-bold">✓</span> @else <span class="w-2 h-2 bg-white rounded-full"></span> @endif
                            </div>
                            <div>
                                <h6 class="text-sm font-extrabold {{ $currentStep == 10 ? 'text-indigo-600' : 'text-slate-800' }}">10. Restore Inventory</h6>
                                <p class="text-xs text-slate-500 mt-0.5">Re-add responder quantities to local station inventory stock records.</p>
                                @if($currentStep == 10)
                                    <div class="mt-4 bg-emerald-50 border border-emerald-200 rounded-2xl p-5 max-w-xl">
                                        <div class="flex items-center gap-3 mb-3 text-emerald-800">
                                            <span class="text-lg">🚑</span>
                                            <span class="text-xs font-black uppercase tracking-widest">Responders Stand-Down Confirmed</span>
                                        </div>
                                        <p class="text-xs text-emerald-700 leading-relaxed">All assigned responders and vehicles have returned safely to station. Click below to restore resources and complete the response.</p>
                                        
                                        <button wire:click="restoreInventory('{{ $alert->id }}')" 
                                                class="mt-4 px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold rounded-xl transition-all">
                                            Restore Inventory & Finalize Response
                                        </button>
                                    </div>
                                @endif

                                @if($currentStep > 10)
                                    <div class="mt-4 bg-emerald-50 border border-emerald-200 rounded-2xl p-4 max-w-xl text-emerald-800">
                                        <p class="text-xs font-bold">✅ Mission Completed Successfully!</p>
                                        <p class="text-[10px] text-emerald-600 mt-1">Incident resolved, all resources returned, and local inventory levels restored.</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        @empty
            <div class="bg-white border border-dashed border-slate-200 rounded-3xl p-12 text-center">
                <p class="text-slate-400 text-sm font-medium italic">No active emergencies for your sector currently.</p>
            </div>
        @endforelse
    </div>
</div>

