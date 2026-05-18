<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>REPORT EMERGENCY | SOS | RescueCore</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <style>
        body { 
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }
        .font-display {
            font-family: 'Outfit', sans-serif;
        }
        #map-picker { 
            height: 280px; 
            border-radius: 16px; 
            border: 2px solid rgba(239, 68, 68, 0.2); 
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }
        .emergency-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
        }
        .sos-button {
            background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
            box-shadow: 0 10px 25px rgba(239, 68, 68, 0.15);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .sos-button:hover { 
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(239, 68, 68, 0.25);
            background: linear-gradient(135deg, #f87171 0%, #dc2626 100%);
        }
        .sos-button:active { 
            transform: translateY(1px); 
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 relative overflow-x-hidden selection:bg-red-500/10">
    <!-- Subtle Background Blobs -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute top-[20%] left-[50%] -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-red-500/5 blur-[150px] rounded-full"></div>
        <div class="absolute bottom-[-10%] -left-[10%] w-[300px] h-[300px] bg-blue-500/5 blur-[120px] rounded-full"></div>
    </div>

    <div class="max-w-lg w-full relative z-10 my-8">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-red-50 border border-red-200 rounded-2xl mb-5 shadow-sm relative">
                <!-- Glowing Outer Pulse Ring -->
                <span class="animate-ping absolute inline-flex h-full w-full rounded-2xl bg-red-500/10 opacity-75"></span>
                <svg class="w-12 h-12 text-red-600 animate-pulse relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h1 class="text-4xl font-black tracking-tight uppercase text-slate-900 font-display">PUBLIC SOS PORTAL</h1>
            <p class="text-slate-500 text-sm mt-2 max-w-sm mx-auto">Report an emergency immediately. Relevant responder networks will receive your location and dispatch instantly.</p>
        </div>

        <form action="{{ route('emergency.store') }}" method="POST" class="emergency-card p-8 rounded-3xl space-y-6">
            @csrf
            <!-- Honeypot anti-spam field -->
            <input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off">
            
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-widest mb-2 font-display">Your Name (Optional)</label>
                    <input type="text" name="reporter_name" placeholder="Anonymous Reporter" class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 py-3 px-4 text-sm placeholder-slate-400 focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-widest mb-2 font-display">Type of Emergency</label>
                    <select name="type" required class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 py-3 px-4 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all">
                        <option value="fire">🔥 Fire Accident</option>
                        <option value="medical">🚑 Medical Emergency</option>
                        <option value="accident">🚗 Road Accident</option>
                        <option value="flood">🌊 Flood / Water Rescue</option>
                        <option value="police">👮 Police / Security</option>
                        <option value="other">🚨 Other Critical Incident</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-widest mb-2 font-display">Incident Title</label>
                    <input type="text" name="title" required placeholder="Short description (e.g., Gas leak at Sector 4)" class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 py-3 px-4 text-sm placeholder-slate-400 focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all">
                </div>

                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-widest font-display">Incident Location</label>
                        <span class="text-[10px] text-emerald-600 font-bold flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            Interactive GPS
                        </span>
                    </div>
                    
                    <div id="map-picker" class="mb-3"></div>
                    
                    <div class="bg-red-50 border border-red-100 rounded-xl p-3 text-xs text-red-800 flex items-start gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-red-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>
                            <strong>How to select:</strong> Click anywhere on the map to snap the marker, or drag it to the exact incident spot.
                        </span>
                    </div>
                    
                    <input type="hidden" name="lat" id="lat">
                    <input type="hidden" name="lng" id="lng">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-widest mb-2 font-display">Details / Situation</label>
                    <textarea name="description" required rows="3" placeholder="Describe the situation (e.g., Many people trapped, heavy smoke, water rising)" class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 py-3 px-4 text-sm placeholder-slate-400 focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-widest mb-2 font-display">Callback Phone Number (Optional)</label>
                    <input type="text" name="contact" placeholder="e.g. +91 99999 99999 (so dispatchers can call you back)" class="w-full bg-white border border-slate-200 rounded-xl text-slate-800 py-3 px-4 text-sm placeholder-slate-400 focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all">
                </div>
            </div>

            <button type="submit" class="sos-button w-full py-4 rounded-xl text-md font-bold uppercase tracking-widest text-white mt-4 flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 animate-pulse" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd" />
                </svg>
                Send Emergency Alert
            </button>
            
            <a href="{{ route('map.index') }}" class="block text-center text-xs text-slate-500 hover:text-slate-800 transition-colors duration-200">
                Cancel and return to map
            </a>
        </form>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Default center of India
            const map = L.map('map-picker', {
                zoomControl: true,
                attributionControl: false
            }).setView([22.9734, 78.6569], 5);
            
            // Styled premium Light Map Tile Layer (CartoDB Voyager)
            L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                maxZoom: 20
            }).addTo(map);

            // Red Emergency Marker
            const redIcon = L.icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
            });

            let marker = L.marker([22.9734, 78.6569], { 
                icon: redIcon,
                draggable: true 
            }).addTo(map);

            function updateCoords(lat, lng) {
                document.getElementById('lat').value = lat.toFixed(6);
                document.getElementById('lng').value = lng.toFixed(6);
            }

            // Set default coordinates in form fields
            updateCoords(22.9734, 78.6569);

            // Handle marker drag completion
            marker.on('dragend', function(e) {
                const pos = marker.getLatLng();
                updateCoords(pos.lat, pos.lng);
            });

            // FIX: Allow selecting location by clicking ANYWHERE on the map
            map.on('click', function(e) {
                const lat = e.latlng.lat;
                const lng = e.latlng.lng;
                marker.setLatLng([lat, lng]);
                updateCoords(lat, lng);
                map.panTo([lat, lng]);
            });

            // Try to get user's current high-precision location automatically
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    map.setView([lat, lng], 15);
                    marker.setLatLng([lat, lng]);
                    updateCoords(lat, lng);
                }, function(error) {
                    console.log("Geolocation lookup declined or failed, using default center.");
                }, {
                    enableHighAccuracy: true
                });
            }

            // Adjust leaflet rendering after map initial load to avoid grey tile issue
            setTimeout(() => {
                map.invalidateSize();
            }, 300);
        });
    </script>
</body>
</html>
