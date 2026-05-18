<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SOS REPORT CONFIRMED | RescueCore</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }
        .font-display {
            font-family: 'Outfit', sans-serif;
        }
        .confirmation-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
        }
        .pulse-container {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 90px;
            height: 90px;
            background: #fef2f2;
            border: 2px solid #fee2e2;
            border-radius: 50%;
            margin-bottom: 24px;
        }
        .pulse-ring-1 {
            animation: pulse-ring 2s cubic-bezier(0.215, 0.610, 0.355, 1) infinite;
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background-color: rgba(239, 68, 68, 0.15);
        }
        .pulse-ring-2 {
            animation: pulse-ring 2s cubic-bezier(0.215, 0.610, 0.355, 1) 0.5s infinite;
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background-color: rgba(239, 68, 68, 0.1);
        }
        @keyframes pulse-ring {
            0% { transform: scale(0.95); opacity: 1; }
            100% { transform: scale(1.6); opacity: 0; }
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 relative overflow-x-hidden selection:bg-red-500/10">
    <!-- Subtle Background Blobs -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute top-[20%] left-[50%] -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-red-500/5 blur-[150px] rounded-full"></div>
        <div class="absolute bottom-[-10%] -left-[10%] w-[300px] h-[300px] bg-emerald-500/5 blur-[120px] rounded-full"></div>
    </div>

    <div class="max-w-lg w-full relative z-10 my-8">
        <div class="confirmation-card p-10 rounded-3xl text-center space-y-6">
            
            <div class="flex justify-center">
                <div class="pulse-container">
                    <span class="pulse-ring-1"></span>
                    <span class="pulse-ring-2"></span>
                    <svg class="w-12 h-12 text-red-600 relative z-10 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>

            <div class="space-y-2">
                <h1 class="text-3xl font-black tracking-tight uppercase text-slate-900 font-display">SOS TRANSMITTED</h1>
                <p class="text-slate-500 text-sm max-w-sm mx-auto leading-relaxed">
                    Your emergency report has been broadcasted to our responder network. Help is being coordinated immediately.
                </p>
            </div>

            <!-- Unique Reference Block -->
            <div class="bg-red-50/50 border border-red-100 rounded-2xl p-4 max-w-sm mx-auto">
                <p class="text-[10px] text-red-500 font-bold uppercase tracking-widest font-display mb-1">Incident Reference ID</p>
                <p class="text-2xl font-black text-red-700 tracking-wider font-mono">
                    #SOS-{{ strtoupper(substr($alert->id, -8)) }}
                </p>
            </div>

            <!-- Quick reported summary -->
            <div class="border border-slate-100 rounded-2xl p-5 text-left text-xs text-slate-600 space-y-3 bg-slate-50/50">
                <div class="flex justify-between pb-2 border-b border-slate-100">
                    <span class="font-bold text-slate-400 uppercase tracking-wider">Title</span>
                    <span class="font-bold text-slate-800">{{ str_replace('[PUBLIC SOS] ', '', $alert->title) }}</span>
                </div>
                <div class="flex justify-between pb-2 border-b border-slate-100">
                    <span class="font-bold text-slate-400 uppercase tracking-wider">Severity</span>
                    <span class="px-2 py-0.5 bg-red-600 text-white rounded font-black uppercase text-[9px] tracking-wider">{{ $alert->severity }}</span>
                </div>
                @if($alert->lat && $alert->lng)
                <div class="flex justify-between pb-2 border-b border-slate-100">
                    <span class="font-bold text-slate-400 uppercase tracking-wider">GPS Position</span>
                    <span class="font-mono text-slate-700 font-medium">{{ number_format($alert->lat, 5) }}, {{ number_format($alert->lng, 5) }}</span>
                </div>
                @endif
                <div class="space-y-1">
                    <span class="font-bold text-slate-400 uppercase tracking-wider block">Description Details</span>
                    <p class="text-slate-500 leading-relaxed italic bg-white p-3 rounded-lg border border-slate-200/50 max-h-24 overflow-y-auto whitespace-pre-line">
                        {{ preg_replace('/Reporter Name:.*?\nCallback Phone:.*?\nEmergency Type:.*?\n\n/s', '', $alert->description) }}
                    </p>
                </div>
            </div>

            <!-- Reassurance & Return -->
            <div class="space-y-4 pt-2">
                <p class="text-[11px] text-slate-400 font-bold uppercase tracking-wider">
                    🔒 Keep this reference ID for call-back confirmation.
                </p>
                
                <a href="{{ route('map.index') }}" class="block w-full py-4 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl transition-all shadow-md text-sm text-center uppercase tracking-widest font-display">
                    Return to situation map
                </a>
            </div>

        </div>
    </div>
</body>
</html>
