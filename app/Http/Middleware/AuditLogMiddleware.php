<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;

class AuditLogMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);
        
        if (auth()->check() && auth()->user()->hasRole('admin')) {
            $ignorePaths = ['admin/audit-logs', 'admin/security', 'admin/dashboard'];
            
            if (!in_array($request->path(), $ignorePaths) && !str_contains($request->path(), 'audit-logs')) {
                AuditLog::log(
                    $request->method() . ' ' . $request->path(),
                    null,
                    $request->all(),
                    ['response_status' => $response->status()]
                );
            }
        }
        
        return $response;
    }
}