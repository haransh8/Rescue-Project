<div class="bg-white border border-slate-200 rounded-3xl shadow-xl overflow-hidden mt-8">
    <div class="px-6 py-5 flex justify-between items-center bg-slate-50 border-b border-slate-200">
        <div>
            <h3 class="text-xl font-bold text-slate-900 tracking-tight">Resource Management</h3>
            <p class="text-slate-500 text-xs mt-1">Real-time equipment and personnel inventory.</p>
        </div>
        <button wire:click="toggleForm" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-lg transition-all shadow-lg shadow-red-600/20">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="{{ $showForm ? 'M6 18L18 6M6 6l12 12' : 'M12 4v16m8-8H4' }}" />
            </svg>
            {{ $showForm ? 'Cancel' : 'Add Resource' }}
        </button>
    </div>

    @if($showForm)
        <div class="p-6 bg-slate-50 border-b border-slate-200 animate-in fade-in slide-in-from-top-4 duration-300">
            <form wire:submit.prevent="saveResource" class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-widest mb-2">Category</label>
                    <select wire:model="type" class="block w-full bg-white border border-slate-200 text-slate-800 rounded-xl focus:border-red-600 focus:ring-red-600 text-sm">
                        <option value="vehicle">Vehicle</option>
                        <option value="personnel">Personnel</option>
                        <option value="equipment">Equipment</option>
                    </select>
                    @error('type') <span class="text-red-600 text-[10px] mt-1 font-bold">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-widest mb-2">Resource Name</label>
                    <input type="text" wire:model="name" class="block w-full bg-white border border-slate-200 text-slate-800 rounded-xl focus:border-red-600 focus:ring-red-600 text-sm" placeholder="e.g. Fire Engine 01">
                    @error('name') <span class="text-red-600 text-[10px] mt-1 font-bold">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-widest mb-2">Unit Count</label>
                    <input type="number" wire:model="quantity" min="1" class="block w-full bg-white border border-slate-200 text-slate-800 rounded-xl focus:border-red-600 focus:ring-red-600 text-sm">
                    @error('quantity') <span class="text-red-600 text-[10px] mt-1 font-bold">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-widest mb-2">Current Status</label>
                    <select wire:model="status" class="block w-full bg-white border border-slate-200 text-slate-800 rounded-xl focus:border-red-600 focus:ring-red-600 text-sm">
                        <option value="available">🟢 Available</option>
                        <option value="deployed">🔴 Deployed</option>
                        <option value="maintenance">🟠 Maintenance</option>
                    </select>
                    @error('status') <span class="text-red-600 text-[10px] mt-1 font-bold">{{ $message }}</span> @enderror
                </div>
                <div class="md:col-span-4 flex justify-end">
                    <button type="submit" class="px-6 py-3 bg-red-600 text-white font-bold rounded-xl hover:bg-red-700 transition-all shadow-md text-sm">
                        {{ $editMode ? 'Update Inventory' : 'Add to Inventory' }}
                    </button>
                </div>
            </form>
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-4 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Classification</th>
                    <th class="px-6 py-4 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Asset Name</th>
                    <th class="px-6 py-4 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Quantity</th>
                    <th class="px-6 py-4 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Status</th>
                    <th class="px-6 py-4 text-right text-[10px] font-bold text-slate-500 uppercase tracking-widest">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($resources as $resource)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 text-[10px] font-bold uppercase tracking-wider border border-slate-200">
                                {{ $resource->type }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-slate-800">{{ $resource->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 font-mono">{{ sprintf("%02d", $resource->quantity) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($resource->status === 'available')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-green-100 text-green-800 text-[10px] font-bold uppercase border border-green-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                                    Available
                                </span>
                            @elseif($resource->status === 'deployed')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-red-100 text-red-800 text-[10px] font-bold uppercase border border-red-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                    Deployed
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold uppercase border border-amber-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    Maintenance
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-xs font-bold">
                            <button wire:click="editResource('{{ $resource->id }}')" class="text-indigo-600 hover:text-indigo-500 mr-4 transition-colors">Edit</button>
                            <button wire:confirm="Are you sure?" wire:click="deleteResource('{{ $resource->id }}')" class="text-red-600 hover:text-red-500 transition-colors">Remove</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <p class="text-slate-500 text-sm italic">No tactical resources logged in inventory.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
