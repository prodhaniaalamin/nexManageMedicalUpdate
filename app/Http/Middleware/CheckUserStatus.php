<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckUserStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (Auth::check()) {
            $user = Auth::user();
            
            // Check if user status is inactive (0)
            if (!$user->status) {
                Auth::logout();
                
                // Redirect to login with error message
                return redirect()->route('login')->withErrors([
                    'email' => 'Your account has been deactivated. Please contact administrator.'
                ]);
            }
        }
        
        return $next($request);
    }
}
