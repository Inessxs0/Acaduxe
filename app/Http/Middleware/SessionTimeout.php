<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SessionTimeout
{
    public function handle(Request $request, Closure $next)
    {
        $timeout = config('session.lifetime') * 60; // secondes
        
        if (auth()->check() && $request->session()->has('last_activity')) {
            $inactive = time() - $request->session()->get('last_activity');
            
            if ($inactive > $timeout) {
                auth()->logout();
                $request->session()->flush();
                return redirect()->route('login')->with('error', 'Session expirée pour inactivité.');
            }
        }
        
        $request->session()->put('last_activity', time());
        
        return $next($request);
    }
}