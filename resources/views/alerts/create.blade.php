<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('alerts.index') }}" class="text-sm text-red-600 hover:text-red-500 font-bold transition-colors duration-150">← Back to Alerts</a>
            <span class="text-slate-300">|</span>
            <h2 class="font-extrabold text-xl text-slate-900 tracking-tight leading-tight font-display">Issue Emergency Alert</h2>
        </div>
    </x-slot>

    @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
        <style>
            #alert-map { 
                height: 280px; 
                width: 100%; 
                border-radius: 12px; 
                border: 1px solid #e2e8f0; 
                z-index: 0; 
            }
        </style>
    @endpush

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-slate-200 shadow-xl rounded-3xl overflow-hidden">
                <div class="bg-gradient-to-r from-red-50 to-red-100/50 border-b border-red-200 px-8 py-5">
                    <p class="text-red-950 font-extrabold text-lg tracking-tight font-display flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-red-600 animate-ping"></span>
                        🚨 Emergency Alert Dispatch
                    </p>
                    <p class="text-red-800/80 text-xs mt-1">This will immediately notify all selected agencies via WebSocket, Email and SMS log alerts.</p>
                </div>

                <form action="{{ route('alerts.store') }}" method="POST" class="p-8 space-y-6">
                    @csrf

                    {{-- Title --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-widest mb-2 font-display">Alert Title *</label>
                        <input type="text" name="title" value="{{ old('title') }}"
                               class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl py-3 px-4 text-sm placeholder-slate-400 focus:border-red-600 focus:ring-red-600 transition-all shadow-sm"
                               placeholder="e.g. Flash Flood — District 4">
                        @error('title') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Description --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-widest mb-2 font-display">Description *</label>
                        <textarea name="description" rows="3"
                                  class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl py-3 px-4 text-sm placeholder-slate-400 focus:border-red-600 focus:ring-red-600 transition-all shadow-sm"
                                  placeholder="Provide actionable details for responding agencies...">{{ old('description') }}</textarea>
                        @error('description') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Severity --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-widest mb-2 font-display">Severity Level *</label>
                        <div class="grid grid-cols-4 gap-2">
                            @foreach(['low' => ['🔵','blue'], 'medium' => ['🟡','yellow'], 'high' => ['🔴','orange'], 'critical' => ['🚨','red']] as $level => [$icon, $color])
                            <label class="cursor-pointer">
                                <input type="radio" name="severity" value="{{ $level }}"
                                       {{ old('severity', 'medium') === $level ? 'checked' : '' }}
                                       class="sr-only peer">
                                <div class="border border-slate-200 rounded-xl p-3 text-center text-xs font-bold capitalize
                                            bg-slate-50 text-slate-600 peer-checked:border-red-600 peer-checked:bg-red-50
                                            peer-checked:text-red-900 hover:border-slate-300 transition-all select-none">
                                    {{ $icon }} {{ $level }}
                                </div>
                            </label>
                            @endforeach
                        </div>
                        @error('severity') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Incident Location (map click) --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-widest mb-2 font-display">
                            Incident Location <span class="text-slate-400 font-normal lowercase">(click the map to pin, optional)</span>
                        </label>
                        <div id="alert-map" class="mb-3"></div>
                        <div class="flex gap-4">
                            <div class="flex-1">
                                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Latitude</label>
                                <input type="number" name="lat" id="lat-input" step="any"
                                       value="{{ old('lat') }}"
                                       class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl py-2 px-3 text-xs focus:border-red-600 focus:ring-red-600 transition-all"
                                       placeholder="e.g. 20.5937">
                            </div>
                            <div class="flex-1">
                                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Longitude</label>
                                <input type="number" name="lng" id="lng-input" step="any"
                                       value="{{ old('lng') }}"
                                       class="w-full bg-white border border-slate-200 text-slate-800 rounded-xl py-2 px-3 text-xs focus:border-red-600 focus:ring-red-600 transition-all"
                                       placeholder="e.g. 78.9629">
                            </div>
                        </div>
                        @error('lat') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        @error('lng') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Agencies --}}
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-widest font-display">Notify Agencies *</label>
                            <button type="button" id="select-all-btn"
                                    class="text-xs text-red-600 hover:text-red-500 font-bold transition-colors duration-150">
                                Select All
                            </button>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-48 overflow-y-auto bg-slate-50 border border-slate-200 rounded-2xl p-4 custom-scrollbar">
                            @foreach($agencies as $agency)
                                <label class="flex items-center gap-2.5 cursor-pointer hover:bg-slate-100 rounded-lg p-2 transition-all">
                                    <input type="checkbox" name="agency_ids[]" value="{{ $agency->id }}"
                                           {{ in_array($agency->id, old('agency_ids', [])) ? 'checked' : '' }}
                                           class="agency-checkbox rounded border-slate-200 bg-white text-red-600 focus:ring-red-500">
                                    <span class="text-xs text-slate-700 font-semibold">
                                        {{ $agency->name }}
                                        <span class="text-[10px] text-slate-500 uppercase tracking-wider">({{ $agency->type }})</span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        @error('agency_ids') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="pt-4 flex gap-3">
                        <button type="submit"
                                class="flex-1 bg-red-600 hover:bg-red-500 text-white font-bold py-4 px-6 rounded-xl shadow-lg shadow-red-600/20 hover:shadow-red-500/30 transition-all flex items-center justify-center gap-2 text-sm uppercase tracking-wider">
                            🚨 Dispatch Alert Now
                        </button>
                        <a href="{{ route('alerts.index') }}"
                           class="px-6 py-4 bg-slate-100 border border-slate-200 rounded-xl text-slate-700 hover:text-slate-900 hover:bg-slate-200 font-semibold text-sm transition-all">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            // ── Map for picking incident location ────────────────────────
            const map     = L.map('alert-map', { attributionControl: false }).setView([20.5937, 78.9629], 5);
            let   pin     = null;
            const latInp  = document.getElementById('lat-input');
            const lngInp  = document.getElementById('lng-input');

            // styled CartoDB Voyager light layer
            L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                maxZoom: 19
            }).addTo(map);

            const redIcon = L.icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
            });

            map.on('click', function (e) {
                const { lat, lng } = e.latlng;
                latInp.value = lat.toFixed(6);
                lngInp.value = lng.toFixed(6);

                if (pin) {
                    pin.setLatLng(e.latlng);
                } else {
                    pin = L.marker(e.latlng, {
                        icon: redIcon
                    }).addTo(map).bindPopup('<span class="text-xs font-bold text-gray-900">Incident Location Set</span>').openPopup();
                }
            });

            // Pre-fill pin if old() values exist
            const oldLat = parseFloat(latInp.value);
            const oldLng = parseFloat(lngInp.value);
            if (!isNaN(oldLat) && !isNaN(oldLng)) {
                map.setView([oldLat, oldLng], 10);
                pin = L.marker([oldLat, oldLng], { icon: redIcon }).addTo(map);
            }

            // ── Select All toggle ────────────────────────────────────────
            let allSelected = false;
            document.getElementById('select-all-btn').addEventListener('click', function () {
                allSelected = !allSelected;
                document.querySelectorAll('.agency-checkbox').forEach(cb => cb.checked = allSelected);
                this.textContent = allSelected ? 'Deselect All' : 'Select All';
            });

            setTimeout(() => {
                map.invalidateSize();
            }, 300);
        });
        </script>
    @endpush
</x-app-layout>
