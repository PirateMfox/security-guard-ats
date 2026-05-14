<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // I-check kung naka-login ang user KAG kung 'admin' ang iya role
        if (Auth::check() && Auth::user()->role === 'admin') {
            // Pasudlon siya
            return $next($request); 
        }

        // Kung applicant siya kag nag-testing sulod sa HR link, i-kik pabalik sa dashboard kag hatagan warning
        return redirect('/dashboard')->with('error', 'Unauthorized Access! You do not have HR privileges.');
    }
}