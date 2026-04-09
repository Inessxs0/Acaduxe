<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $helpers = app_path('helpers.php');
        if (file_exists($helpers)) {
            require_once $helpers;
        }
    }

    public function boot(): void
    {
        // Partager la direction de la langue avec toutes les vues
        View::composer('*', function ($view) {
            $direction = app()->getLocale() == 'ar' ? 'rtl' : 'ltr';
            $view->with('direction', $direction);
        });
    }
}