<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Alert;

class StatusController extends Controller
{
    public function index()
    {
        return response()->json([
            'active_agencies' => Agency::where('status', 'approved')->count(),
            'active_alerts'   => Alert::where('is_active', true)->count(),
            'timestamp'       => now()->toISOString(),
        ]);
    }
}
