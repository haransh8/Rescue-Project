<?php

namespace App\Http\Controllers;

use App\Jobs\SendEmergencyAlert;
use App\Models\Agency;
use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PublicEmergencyController extends Controller
{
    /**
     * Show the public SOS reporting form.
     */
    public function create()
    {
        return view('emergency.report');
    }

    /**
     * Store the public SOS report and automatically dispatch to relevant agencies.
     */
    public function store(Request $request)
    {
        // 1. Bot Honeypot Check (Silently reject bot submissions)
        if ($request->filled('website')) {
            Log::warning('Public SOS rejected: Bot honeypot field was filled.');
            return redirect()->back();
        }

        // 2. Validate essential fields (no emails, passwords or unnecessary bloat)
        $validated = $request->validate([
            'type'          => 'required|string',
            'title'         => 'required|string|max:255',
            'description'   => 'required|string',
            'lat'           => 'required|numeric|between:-90,90',
            'lng'           => 'required|numeric|between:-180,180',
            'contact'       => 'nullable|string|max:30',
            'reporter_name' => 'nullable|string|max:255',
        ]);

        $reporterName = $validated['reporter_name'] ?: 'Anonymous';
        $contactPhone = $validated['contact'] ?: 'Not provided';

        // Format description clearly for the administrative portal & agencies
        $formattedDescription = "Reporter Name: {$reporterName}\n" .
                               "Callback Phone: {$contactPhone}\n" .
                               "Emergency Type: " . strtoupper($validated['type']) . "\n\n" .
                               $validated['description'];

        // 3. Create the Alert dynamically in MongoDB with source details
        $alert = Alert::create([
            'title'       => "[PUBLIC SOS] " . $validated['title'],
            'description' => $formattedDescription,
            'severity'    => 'high', // Public reports defaulted to HIGH urgency
            'lat'         => $validated['lat'],
            'lng'         => $validated['lng'],
            'issued_by'   => null, // Null indicates Guest submission
            'is_active'   => true,
            'source'      => 'public',
        ]);

        // 4. Automatically find relevant response agencies
        $emergencyType = strtolower($validated['type']);
        $agencyTypeMap = [
            'fire'     => ['fire', 'fire brigade'],
            'medical'  => ['medical', 'ambulance', 'hospital'],
            'accident' => ['police', 'medical', 'road accident', 'ambulance'],
            'police'   => ['police'],
            'flood'    => ['flood', 'ngo', 'search rescue', 'food supply'],
            'other'    => ['ngo', 'police'],
        ];

        $targetTypes = $agencyTypeMap[$emergencyType] ?? [$emergencyType, 'ngo'];

        $agencies = Agency::where('status', 'approved')
            ->where(function($query) use ($targetTypes) {
                foreach ($targetTypes as $type) {
                    $query->orWhere('type', 'like', "%{$type}%");
                }
            })
            ->get();

        if ($agencies->isEmpty()) {
            $agencies = Agency::where('status', 'approved')->limit(5)->get();
        }

        // Attach agencies and dispatch standard job
        $alert->agencies()->attach($agencies->pluck('id')->all());
        SendEmergencyAlert::dispatch($alert, $agencies);

        // 5. Notify Super Admin Immediately via raw SMTP email
        try {
            $refNumber = strtoupper(substr($alert->id, -8));
            Mail::raw(
                "🚨 A new public emergency SOS has been reported!\n\n" .
                "Reference No: #SOS-{$refNumber}\n" .
                "Title: {$alert->title}\n" .
                "Reporter Name: {$reporterName}\n" .
                "Callback Phone: {$contactPhone}\n" .
                "Emergency Type: " . strtoupper($validated['type']) . "\n" .
                "Coordinates: {$alert->lat}, {$alert->lng}\n\n" .
                "Description Details:\n{$validated['description']}\n\n" .
                "Please log in to the Command Center to assign or monitor response agencies.",
                function ($message) use ($alert) {
                    $message->to('mohitparmar22584@gmail.com')
                            ->subject("🚨 [PUBLIC SOS] Urgent Action Required: {$alert->title}");
                }
            );
        } catch (\Exception $e) {
            Log::error("Super admin email broadcast failed: " . $e->getMessage());
        }

        // 6. Direct return of the beautiful confirmation reassurance page
        return view('emergency.confirmation', compact('alert'));
    }
}
