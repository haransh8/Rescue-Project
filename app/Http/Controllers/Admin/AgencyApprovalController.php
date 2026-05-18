<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use Illuminate\Http\Request;
use App\Jobs\SendAgencyWelcomeEmail;

class AgencyApprovalController extends Controller
{
    public function index()
    {
        $pendingAgencies = Agency::with('documents')->where('status', 'pending')->orderBy('created_at', 'desc')->get();
        return view('admin.agencies.index', compact('pendingAgencies'));
    }

    public function approve(Request $request, Agency $agency)
    {
        if ($agency->status !== 'pending') {
            return back()->with('error', 'Agency is not pending approval.');
        }

        $agency->update(['status' => 'approved']);

        // Find the user associated with this agency
        $user = $agency->users()->first();

        if ($user) {
            // Assign the role NOW as per the flowchart
            $user->assignRole('agency_admin');
            
            SendAgencyWelcomeEmail::dispatch($user, $agency);
        }

        return back()->with('status', 'Agency approved successfully. Role assigned and welcome email dispatched.');
    }

    public function reject(Request $request, Agency $agency)
    {
        if ($agency->status !== 'pending') {
            return back()->with('error', 'Agency is not pending approval.');
        }

        $agency->update(['status' => 'rejected']);

        $user = $agency->users()->first();

        if ($user) {
            \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\AgencyRejectedMail($user, $agency));
        }

        return back()->with('status', 'Agency registration rejected. User notified.');
    }
}
