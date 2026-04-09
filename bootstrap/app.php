<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

// Importer les middlewares
use App\Http\Middleware\SetLocale;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\StudentMiddleware;
use App\Http\Middleware\TwoFactorMiddleware;
use App\Http\Middleware\AuditLogMiddleware;
use App\Http\Middleware\IpWhitelistMiddleware;
use App\Http\Middleware\SessionTimeout;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        // ✅ AJOUTER LE MIDDLEWARE SetLocale DANS LE GROUPE 'web'
        $middleware->web([
            SetLocale::class,
            SessionTimeout::class,
        ]);
        
        // ✅ AJOUTER LES ALIAS POUR LES ALIAS DE RÔLES
        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'student' => StudentMiddleware::class,
            '2fa' => TwoFactorMiddleware::class,
            'audit' => AuditLogMiddleware::class,
            'ip.whitelist' => IpWhitelistMiddleware::class,
            'session.timeout' => SessionTimeout::class,
        ]);
        
        // Optionnel : Ajouter d'autres middlewares globaux si nécessaire
        // $middleware->append([
        //     \Illuminate\Http\Middleware\HandleCors::class,
        // ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
    


