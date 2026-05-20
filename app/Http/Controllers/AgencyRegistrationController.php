<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Auth;

class AgencyRegistrationController extends Controller
{
    public function create()
    {
        return view('agencies.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'email'       => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password'    => ['required', 'confirmed', Rules\Password::defaults()],
            'agency_name' => ['required', 'string', 'max:255'],
            'agency_type' => ['required', 'in:fire,medical,police,rescue,civil_defense'],
        ]);

        $agency = Agency::create([
            'name' => $request->agency_name,
            'type' => $request->agency_type,
            'registration_no' => 'REG-' . strtoupper(uniqid()),
            'phone' => null,
            'address' => null,
            'status' => 'pending',
        ]);

        $user = User::create([
            'name' => $request->agency_name . ' Admin',
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'agency_id' => $agency->id,
        ]);

        // Notify Super Admin
        $admin = User::where('email', env('ADMIN_EMAIL'))->first();
        if ($admin) {
            \Illuminate\Support\Facades\Mail::to($admin->email)->send(new \App\Mail\NewAgencyRegistrationMail($agency, $user));
        }

        return redirect('/')->with('status', 'Your agency registration has been submitted and is pending approval. You will receive an email once it is reviewed.');
    }
}
