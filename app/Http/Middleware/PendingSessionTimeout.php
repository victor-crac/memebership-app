<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;

class PendingSessionTimeout
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {   

       if (Session::has('pending_user')) {
            $expiresAt = Session::get('expires_at');

            // If expired, log out and clear session
            if (now()->greaterThan($expiresAt)) {
                Auth::logout();
                Session::flush();
                request()->session()->invalidate();
    request()->session()->regenerateToken();
    
    return redirect('/login')
        ->with('message', 'Your session has expired. Please wait for admin approval via email.')
        ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
        ->header('Pragma', 'no-cache')
        ->header('Expires', '0');

            }
        }
        

        return $next($request);
    }
}
