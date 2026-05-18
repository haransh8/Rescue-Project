<x-app-layout>
    <div id="map" style="height: calc(100vh - 64px); width: 100%; position: relative; z-index: 10;"></div>

    {{-- Premium Floating UI (Sub-header) --}}
    <div class="map-header">
        <h1>
            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Live Command Map
        </h1>
        <div class="status-badge">
            <span class="status-pulse"></span>
            Real-time Feed Active
        </div>
        
        <div class="mt-4 grid grid-cols-2 gap-3 text-[10px] text-slate-500 font-bold uppercase tracking-wider">
            <div class="bg-slate-50 p-2 rounded-lg text-center border border-slate-100">
                <span class="block text-red-600 mb-1">Signal</span>
                Encrypted
            </div>
            <div class="bg-slate-50 p-2 rounded-lg text-center border border-slate-100">
                <span class="block text-blue-600 mb-1">Network</span>
                Reverb
            </div>
        </div>

        <a href="{{ route('emergency.report') }}" 
           class="emergency-btn">
            🚨 REPORT EMERGENCY SOS
        </a>
    </div>


    {{-- Global Alert Banner --}}
    <div id="global-alert-banner" class="hidden fixed top-4 left-1/2 -translate-x-1/2 z-[2000] w-full max-w-2xl px-4 animate-in fade-in slide-in-from-top-4 duration-500">
        <div class="bg-red-600 text-white p-4 rounded-2xl shadow-2xl border border-red-500 flex items-center gap-4">
            <div class="flex-shrink-0 w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center animate-pulse">
                <span class="text-2xl">🚨</span>
            </div>
            <div class="flex-1">
                <h3 id="alert-title" class="font-black text-sm uppercase tracking-tighter italic">CRITICAL EMERGENCY ALERT</h3>
                <p id="alert-desc" class="text-xs font-medium text-red-100 line-clamp-1">Loading incident details...</p>
            </div>
            <button onclick="document.getElementById('global-alert-banner').classList.add('hidden')" class="bg-black/20 hover:bg-black/40 p-2 rounded-lg transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    @push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        .map-header {
            position: absolute;
            top: 20px;
            left: 20px;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            padding: 24px;
            border-radius: 20px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            min-width: 280px;
        }
        .map-header h1 { margin: 0; font-size: 1.1rem; font-weight: 800; color: #1e293b; display: flex; align-items: center; gap: 10px; }
        .status-badge { display: inline-flex; align-items: center; padding: 4px 10px; background: #f0fdf4; color: #16a34a; border-radius: 99px; font-size: 9px; font-weight: 800; text-transform: uppercase; margin-top: 12px; border: 1px solid #dcfce7; }
        .status-pulse { height: 6px; width: 6px; background: #22c55e; border-radius: 50%; margin-right: 6px; animation: pulse-green 2s infinite; }
        @keyframes pulse-green { 0% { transform: scale(0.95); opacity: 1; } 50% { transform: scale(1.5); opacity: 0.5; } 100% { transform: scale(0.95); opacity: 1; } }
        
        .emergency-btn { 
            display: flex; 
            justify-content: center; 
            margin-top: 20px; 
            padding: 14px; 
            background: #ef4444; 
            color: white; 
            font-weight: 800; 
            font-size: 0.75rem; 
            border-radius: 12px; 
            transition: all 0.3s; 
            box-shadow: 0 8px 20px rgba(239, 68, 68, 0.2);
            text-decoration: none;
        }
        .emergency-btn:hover { background: #dc2626; transform: translateY(-2px); box-shadow: 0 12px 25px rgba(239, 68, 68, 0.3); }

        .resource-tag { display: inline-flex; align-items: center; padding: 2px 6px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; font-size: 9px; color: #64748b; font-weight: 600; margin-right: 4px; margin-bottom: 4px; }
        
        .alert-marker-pulse { border-radius: 50%; background: rgba(239, 68, 68, 0.6); box-shadow: 0 0 0 rgba(239, 68, 68, 0.4); animation: alert-pulse 1.5s infinite; }
        @keyframes alert-pulse { 0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.6); } 70% { box-shadow: 0 0 0 15px rgba(239, 68, 68, 0); } 100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); } }
        
        .leaflet-popup-content-wrapper { border-radius: 16px; padding: 5px; }
        .leaflet-popup-tip { box-shadow: none; }
    </style>
    @endpush

    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const initialAgencies = @json($agencies);
            const activeAlerts    = @json($activeAlerts ?? []);
            
            const map = L.map('map', { zoomControl: false, attributionControl: false }).setView([22.9734, 78.6569], 5);
            L.control.zoom({ position: 'bottomright' }).addTo(map);
            
            // Premium Light Map Tiles
            L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png').addTo(map);

            const markers = {};
            const lastUpdated = {};

            const updateAgencyMarker = (agency) => {
                if (!agency.lat || !agency.lng) return;
                
                lastUpdated[agency.id] = Date.now();
                const latLng = [agency.lat, agency.lng];
                
                // Build resource list HTML
                let resourcesHtml = '';
                if (agency.resources && agency.resources.length > 0) {
                    resourcesHtml = '<div style="margin-top:8px;">' + 
                        agency.resources.slice(0, 4).map(r => `<span class="resource-tag">${r.name}: ${r.quantity}</span>`).join('') +
                        (agency.resources.length > 4 ? '<span class="resource-tag">...</span>' : '') +
                        '</div>';
                }

                const popupContent = `
                    <div style="min-width:180px;">
                        <p style="margin:0; font-size:9px; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.05em;">Approved Agency</p>
                        <h4 style="margin:2px 0; font-weight:800; color:#1e293b; font-size:14px;">${agency.name}</h4>
                        <div style="display:inline-block; padding:2px 8px; background:#e0f2fe; border-radius:4px; font-size:10px; color:#0369a1; font-weight:800; text-transform:uppercase;">${agency.type}</div>
                        ${resourcesHtml}
                    </div>
                `;

                if (markers[agency.id]) {
                    markers[agency.id].setLatLng(latLng).setPopupContent(popupContent);
                } else {
                    const color = getIconColor(agency.type);
                    const icon = new L.Icon({
                        iconUrl: `https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-${color}.png`,
                        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                        iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
                    });
                    markers[agency.id] = L.marker(latLng, { icon }).addTo(map).bindPopup(popupContent);
                }
            };

            const getIconColor = (type) => {
                const t = (type || '').toLowerCase();
                if (t.includes('fire')) return 'orange';
                if (t.includes('police')) return 'blue';
                if (t.includes('medical') || t.includes('ambulance')) return 'green';
                if (t.includes('ngo') || t.includes('rescue')) return 'violet';
                return 'red';
            };

            const renderAlertPin = (alert) => {
                if (!alert.lat || !alert.lng) return;
                const pulseIcon = L.divIcon({ className: 'alert-marker-pulse', iconSize: [12, 12], iconAnchor: [6, 6] });
                L.marker([alert.lat, alert.lng], { icon: pulseIcon }).addTo(map).bindPopup(`
                    <div style="padding:4px;">
                        <p style="margin:0; font-weight:800; color:#ef4444; font-size:10px; text-transform:uppercase;">🚨 SOS ALERT</p>
                        <h4 style="margin:4px 0; font-weight:800; color:#1e293b;">${alert.title}</h4>
                        <p style="margin:0; color:#64748b; font-size:11px; line-height:1.4;">${alert.description}</p>
                    </div>
                `);
            };

            // Initial load
            initialAgencies.forEach(updateAgencyMarker);
            activeAlerts.forEach(renderAlertPin);

            // Real-time updates via Reverb
            if (typeof window.Echo !== 'undefined') {
                window.Echo.channel('agency-resources').listen('.ResourceStatusChanged', (e) => {
                    // Update our data store and marker popup if the agency is on the map
                    if (markers[e.agency_id]) {
                        // We need the lat/lng from the existing marker to refresh it
                        const existingMarker = markers[e.agency_id];
                        const latLng = existingMarker.getLatLng();
                        
                        updateAgencyMarker({ 
                            id: e.agency_id, 
                            lat: latLng.lat, 
                            lng: latLng.lng, 
                            name: e.name || markers[e.agency_id].options.title || "Agency", // Attempt to preserve name
                            type: e.type || "Rescue", 
                            resources: e.resources 
                        });
                    }
                });

                window.Echo.channel('emergency-alerts').listen('.AlertIssued', (e) => {
                    const banner = document.getElementById('global-alert-banner');
                    const title  = document.getElementById('alert-title');
                    const desc   = document.getElementById('alert-desc');

                    if (banner && e.severity === 'high' || e.severity === 'critical') {
                        title.innerText = `🚨 ${e.title}`;
                        desc.innerText  = e.description;
                        banner.classList.remove('hidden');
                        
                        // Also render a fresh pin if location is provided
                        if (e.lat && e.lng) renderAlertPin(e);
                    }
                });
            }

            // Stale marker cleanup (10 min TTL)
            setInterval(() => {
                const now = Date.now();
                Object.keys(lastUpdated).forEach(id => {
                    if (now - lastUpdated[id] > 600000) { // 10 minutes
                        if (markers[id]) {
                            map.removeLayer(markers[id]);
                            delete markers[id];
                            delete lastUpdated[id];
                        }
                    }
                });
            }, 30000); // Check every 30 seconds


        });
    </script>
    @endpush
</x-app-layout>