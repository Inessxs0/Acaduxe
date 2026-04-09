<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $direction ?? 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Acaduxe') }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Syne:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        /* Force background gradient for student layout */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html, body {
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e) !important;
            min-height: 100vh !important;
            font-family: 'DM Sans', sans-serif;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 80%, rgba(100, 80, 200, 0.2), rgba(0, 0, 0, 0.3));
            pointer-events: none;
            z-index: 0;
        }
        
        /* Supprime tous les backgrounds blancs */
        .min-h-screen, .bg-white, .bg-gray-100, .bg-gray-50, .bg-gray-800,
        .dark\:bg-gray-800, .dark\:bg-gray-900, .bg-white\/90,
        [class*="bg-white"], [class*="bg-gray"] {
            background: transparent !important;
        }
        
        /* Main content container */
        main {
            position: relative;
            z-index: 1;
        }
        
        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-fade-in {
            animation: fadeIn 0.4s ease-out;
        }
    </style>
</head>
<body>
    <div class="min-h-screen">
        @include('layouts.navigation')
        
        <!-- Page Heading -->
        @isset($header)
            <header class="shadow" style="background: rgba(15, 25, 45, 0.5); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255,255,255,0.08);">
                <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main class="animate-fade-in">
            {{ $slot }}
        </main>
    </div>
</body>
</html>