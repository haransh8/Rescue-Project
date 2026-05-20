<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAgencyStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // Super Admins bypass status check
        if ($user->hasRole('super_admin')) {
            return $next($request);
        }

        // Check if user has an agency and if it's approved
        if ($user->agency_id) {
            $agency = \App\Models\Agency::find($user->agency_id);
            
            if ($agency && $agency->status !== 'approved') {
                auth()->logout();
                
                $message = match($agency->status) {
                    'pending' => 'Your agency registration is pending approval.',
                    'rejected' => 'Your agency registration was rejected.',
                    default => 'Your account is not active.'
                };

                return redirect()->route('login')->with('status', $message);
            }
        } elseif (!$user->hasRole('super_admin') && !$user->hasRole('agency_admin')) {
            // User has no agency and no recognized role — block access
            auth()->logout();
            return redirect()->route('login')->with('status', 'Your account is not authorized.');
        }

        return $next($request);
    }
}
