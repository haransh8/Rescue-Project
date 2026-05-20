<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\User;
use Illuminate\Http\Request;

class AgencyManagementController extends Controller
{
    public function index()
    {
        $agencies = Agency::with('users')->orderBy('created_at', 'desc')->get();
        return view('admin.management.agencies', compact('agencies'));
    }

    public function update(Request $request, Agency $agency)
    {
        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'type'   => 'required|in:fire,medical,police,rescue,civil_defense',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $agency->update($validated);

        return back()->with('status', 'Agency details updated successfully.');
    }

    public function destroy(Agency $agency)
    {
        // 1. Delete all messages received by the agency
        \App\Models\Message::where('receiver_agency_id', $agency->id)->delete();

        // 2. Delete all messages sent by users of this agency, and delete the users themselves
        $userIds = $agency->users()->pluck('id')->toArray();
        if (!empty($userIds)) {
            \App\Models\Message::whereIn('sender_id', $userIds)->delete();
            \App\Models\User::whereIn('_id', $userIds)->delete();
        }

        // 3. Delete all resources owned by the agency
        $agency->resources()->delete();

        // 4. Detach the agency from all alerts (cleans up pivot relationships)
        $agencyIdString = (string)$agency->id;
        $alerts = \App\Models\Alert::whereNotNull('agency_assignments')->get();
        foreach ($alerts as $alert) {
            $assignments = $alert->agency_assignments ?? [];
            $filtered = [];
            foreach ($assignments as $assignment) {
                $assignment = (array)$assignment;
                $assignmentAgencyId = isset($assignment['agency_id']) ? (string)$assignment['agency_id'] : '';
                if ($assignmentAgencyId !== $agencyIdString) {
                    $filtered[] = $assignment;
                }
            }
            $alert->agency_assignments = $filtered;
            $alert->save();
        }

        // 5. Finally, delete the agency itself
        $agency->delete();

        return redirect()->route('admin.management.agencies')->with('status', 'Agency and all its associated data have been completely removed.');
    }
}
