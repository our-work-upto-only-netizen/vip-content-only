<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckPaidUser
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (!$user || !$user->is_paid) {
            // abort(403, 'Access denied. Paid membership required.');
            flash()->success('Access denied. Paid membership required.');
            return redirect()->route('frontend.home');
            
        }

        return $next($request);
    }
}
