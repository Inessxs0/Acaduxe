<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Récupérer la langue depuis la session
        if (session()->has('locale')) {
            app()->setLocale(session('locale'));
        }
        
        // Partager la direction avec toutes les vues (pour RTL)
        $direction = app()->getLocale() == 'ar' ? 'rtl' : 'ltr';
        View::share('direction', $direction);
        
        return $next($request);
    }
}