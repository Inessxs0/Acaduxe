<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IpWhitelistMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $allowedIps = setting('allowed_ips', []);
        
        if (empty($allowedIps)) {
            return $next($request);
        }
        
        $clientIp = $request->ip();
        
        if (!in_array($clientIp, $allowedIps)) {
            abort(403, 'Accès non autorisé depuis cette adresse IP.');
        }
        
        return $next($request);
    }
}