<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white p-8 rounded-3xl border border-slate-200 shadow-xl relative overflow-hidden">
                <div class="relative z-10">
                    <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight font-display">Agency Network</h2>
                    <p class="text-slate-500 font-medium mt-1">Manage all registered response units and their operational status.</p>
                </div>
                <div class="flex gap-3 relative z-10">
                    <a href="{{ route('admin.reports.index') }}" class="px-6 py-3 bg-slate-100 hover:bg-slate-200 border border-slate-200 text-slate-700 text-sm font-bold rounded-xl transition-all">Back to Dashboard</a>

                </div>
                <div class="absolute -right-24 -top-24 w-48 h-48 bg-indigo-500/5 rounded-full blur-3xl"></div>
            </div>

            @if (session('status'))
                <div class="p-6 bg-green-50 border border-green-200 text-green-800 rounded-3xl text-sm font-bold flex items-center gap-3 shadow-sm">
                    <svg class="w-5 h-5 text-green-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <div class="bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 text-[10px] font-black uppercase tracking-widest border-b border-slate-200">
                                <th class="px-8 py-4">Agency Details</th>
                                <th class="px-8 py-4">Status</th>
                                <th class="px-8 py-4">Associated Users</th>
                                <th class="px-8 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($agencies as $a)
                            <tr class="group hover:bg-slate-50 transition-colors">
                                <td class="px-8 py-6">
                                    <p class="text-sm font-bold text-slate-800 group-hover:text-red-600 transition-colors">{{ $a->name }}</p>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="text-[10px] font-bold text-indigo-700 uppercase tracking-wider bg-indigo-50 px-2 py-0.5 rounded border border-indigo-200">{{ $a->type }}</span>
                                        <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                                        <span class="text-[10px] font-mono text-slate-500">Reg: {{ $a->registration_no }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <span class="px-3 py-1 rounded-full text-[9px] font-bold uppercase tracking-wider border 
                                        {{ $a->status === 'approved' ? 'bg-green-100 text-green-800 border-green-200' : ($a->status === 'pending' ? 'bg-amber-100 text-amber-800 border-amber-200' : 'bg-red-100 text-red-800 border-red-200') }}">
                                        {{ $a->status }}
                                    </span>
                                </td>
                                <td class="px-8 py-6">
                                    <p class="text-xs font-bold text-slate-700">{{ $a->users->count() }} Members</p>
                                    <p class="text-[10px] text-slate-500 truncate max-w-[150px] font-mono mt-0.5">{{ $a->users->first()->email ?? 'No Admin' }}</p>
                                </td>
                                 <td class="px-8 py-6 text-right">
                                     <div class="flex justify-end gap-2">
                                         <button 
                                             class="p-2 text-slate-400 hover:text-indigo-600 hover:bg-slate-100 rounded-lg transition-all" 
                                             title="Edit Agency"
                                             onclick="openEditModal('{{ $a->id }}', '{{ addslashes($a->name) }}', '{{ $a->type }}', '{{ $a->status }}')"
                                         >
                                             <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                         </button>
                                         @if($a->status === 'pending')
                                             <form action="{{ route('admin.agencies.approve', $a) }}" method="POST" class="inline">
                                                 @csrf
                                                 <button type="submit" class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-lg transition-all" title="Quick Approve">
                                                     <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                 </button>
                                             </form>
                                         @endif
                                         <form action="{{ route('admin.management.agencies.destroy', $a) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to completely remove this agency? This will delete all its users, resources, messages, and dispatch records.');">
                                             @csrf
                                             @method('DELETE')
                                             <button type="submit" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all" title="Delete Agency">
                                                 <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                             </button>
                                         </form>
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

     <!-- Edit Agency Modal -->
     <div id="edit-agency-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
         <!-- Backdrop -->
         <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closeEditModal()"></div>
         
         <!-- Modal Content -->
         <div class="relative bg-white rounded-3xl shadow-2xl border border-slate-200 w-full max-w-lg overflow-hidden transform transition-all duration-300 scale-95 opacity-0 z-10" id="modal-container">
             <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                 <div>
                     <h3 class="text-xl font-bold text-slate-800 tracking-tight font-display">Edit Agency Details</h3>
                     <p class="text-xs text-slate-500 font-medium">Update the operational parameters of the response unit.</p>
                 </div>
                 <button onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 transition-colors p-1.5 hover:bg-slate-100 rounded-xl">
                     <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                 </button>
             </div>
             
             <form id="edit-agency-form" method="POST" class="p-8 space-y-6">
                 @csrf
                 @method('PATCH')
                 
                 <div>
                     <label class="block text-xs font-black text-slate-500 uppercase tracking-wider mb-2">Agency Name</label>
                     <input type="text" name="name" id="edit-agency-name" required
                            class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 outline-none shadow-sm transition-all">
                 </div>
                 
                 <div class="grid grid-cols-2 gap-4">
                     <div>
                         <label class="block text-xs font-black text-slate-500 uppercase tracking-wider mb-2">Specialization</label>
                         <select name="type" id="edit-agency-type" required
                                 class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 outline-none shadow-sm transition-all">
                             <option value="fire">Fire</option>
                             <option value="medical">Medical</option>
                             <option value="police">Police</option>
                             <option value="rescue">Rescue</option>
                             <option value="other">Other</option>
                         </select>
                     </div>
                     <div>
                         <label class="block text-xs font-black text-slate-500 uppercase tracking-wider mb-2">Verification Status</label>
                         <select name="status" id="edit-agency-status" required
                                 class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 outline-none shadow-sm transition-all font-bold">
                             <option value="pending" class="text-amber-600">Pending</option>
                             <option value="approved" class="text-green-600">Approved</option>
                             <option value="rejected" class="text-red-600">Rejected</option>
                         </select>
                     </div>
                 </div>
                 
                 <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                     <button type="button" onclick="closeEditModal()"
                             class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition-all border border-slate-200">
                         Cancel
                     </button>
                     <button type="submit"
                             class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold rounded-xl transition-all shadow-lg shadow-indigo-600/20">
                         Save Changes
                     </button>
                 </div>
             </form>
         </div>
     </div>

     <script>
         function openEditModal(id, name, type, status) {
             const modal = document.getElementById('edit-agency-modal');
             const container = document.getElementById('modal-container');
             const form = document.getElementById('edit-agency-form');
             
             // Populate inputs
             document.getElementById('edit-agency-name').value = name;
             document.getElementById('edit-agency-type').value = type;
             document.getElementById('edit-agency-status').value = status;
             
             // Set dynamic form action
             form.action = `/admin/management/agencies/${id}`;
             
             // Show modal with animation
             modal.classList.remove('hidden');
             setTimeout(() => {
                 container.classList.remove('scale-95', 'opacity-0');
                 container.classList.add('scale-100', 'opacity-100');
             }, 10);
         }

         function closeEditModal() {
             const modal = document.getElementById('edit-agency-modal');
             const container = document.getElementById('modal-container');
             
             container.classList.remove('scale-100', 'opacity-100');
             container.classList.add('scale-95', 'opacity-0');
             
             setTimeout(() => {
                 modal.classList.add('hidden');
             }, 300);
         }
     </script>
</x-app-layout>
