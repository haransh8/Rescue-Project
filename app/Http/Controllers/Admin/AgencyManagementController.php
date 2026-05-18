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
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $agency->update($validated);

        return back()->with('status', 'Agency details updated successfully.');
    }

}
