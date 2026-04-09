@props(['title' => 'Admin Panel'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $direction ?? 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — Acaduxe Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            min-height: 100vh;
            background: #07070f !important;
            font-family: 'DM Sans', sans-serif;
            color: #fff;
            overflow-x: hidden;
        }

        /* Kill tous les backgrounds Tailwind */
        .bg-white, .bg-gray-100, .bg-gray-50, .bg-gray-800, .bg-gray-900,
        [class*="bg-white"], [class*="bg-gray"], [class*="bg-slate"] {
            background: transparent !important;
            background-color: transparent !important;
        }

        /* Orbes */
        .admin-orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(100px);
            pointer-events: none;
            z-index: 0;
        }
        .orb-a { width: 600px; height: 600px; background: #2d1b69; top: -200px; left: -100px; opacity: 0.5; animation: oa 12s ease-in-out infinite alternate; }
        .orb-b { width: 400px; height: 400px; background: #0d6e6e; bottom: -100px; right: 200px; opacity: 0.3; animation: ob 10s ease-in-out infinite alternate; }
        .orb-c { width: 300px; height: 300px; background: #4c1d95; top: 40%; right: -50px; opacity: 0.2; animation: oc 8s ease-in-out infinite alternate; }
        @keyframes oa { from { transform: translate(0,0); } to { transform: translate(30px,20px); } }
        @keyframes ob { from { transform: translate(0,0); } to { transform: translate(-20px,15px); } }
        @keyframes oc { from { transform: translate(0,0); } to { transform: translate(10px,-20px); } }

        /* Grid bg */
        .admin-grid-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            background-image:
                linear-gradient(rgba(124,58,237,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(124,58,237,0.03) 1px, transparent 1px);
            background-size: 48px 48px;
        }

        /* Wrapper */
        .admin-wrapper {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Topbar */
        .admin-topbar {
            height: 64px;
            background: rgba(255,255,255,0.02);
            border-bottom: 0.5px solid rgba(255,255,255,0.07);
            backdrop-filter: blur(20px);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar-logo img {
            height: 34px;
            width: auto;
            mix-blend-mode: lighten;
            filter: drop-shadow(0 0 12px rgba(124,58,237,0.5));
        }

        .topbar-badge {
            background: rgba(124,58,237,0.15);
            border: 0.5px solid rgba(124,58,237,0.35);
            border-radius: 6px;
            padding: 3px 10px;
            font-size: 11px;
            font-weight: 600;
            color: #a78bfa;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-left: 10px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar-lang {
            display: flex;
            gap: 4px;
        }

        .lang-btn {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            color: rgba(255,255,255,0.45);
            background: transparent;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.2s, color 0.2s;
        }
        .lang-btn:hover { background: rgba(255,255,255,0.07); color: #fff; }
        .lang-btn.active { background: #7c3aed; color: #fff; }

        .topbar-avatar {
            width: 34px; height: 34px;
            background: linear-gradient(135deg, #7c3aed, #0d9488);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 600; color: #fff;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .topbar-avatar:hover { transform: scale(1.05); }

        /* Body layout */
        .admin-body {
            display: flex;
            flex: 1;
        }

        /* Sidebar */
        .admin-sidebar {
            width: 240px;
            min-height: calc(100vh - 64px);
            background: rgba(255,255,255,0.02);
            border-right: 0.5px solid rgba(255,255,255,0.06);
            backdrop-filter: blur(10px);
            padding: 24px 16px;
            flex-shrink: 0;
            position: sticky;
            top: 64px;
            height: calc(100vh - 64px);
            overflow-y: auto;
        }

        .sidebar-section-label {
            font-size: 10px;
            font-weight: 600;
            color: rgba(255,255,255,0.2);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 0 12px;
            margin-bottom: 8px;
            margin-top: 20px;
        }
        .sidebar-section-label:first-child { margin-top: 0; }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 10px;
            font-size: 13.5px;
            color: rgba(255,255,255,0.45);
            text-decoration: none;
            transition: background 0.15s, color 0.15s;
            margin-bottom: 2px;
            white-space: nowrap;
        }
        .sidebar-link:hover { background: rgba(255,255,255,0.06); color: rgba(255,255,255,0.85); }
        .sidebar-link.active { background: rgba(124,58,237,0.18); color: #c4b5fd; border: 0.5px solid rgba(124,58,237,0.25); }

        .sidebar-icon {
            width: 30px; height: 30px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
        }
        .sidebar-link.active .sidebar-icon { background: rgba(124,58,237,0.2); }
        .sidebar-link:hover .sidebar-icon { background: rgba(255,255,255,0.06); }

        .sidebar-divider {
            height: 0.5px;
            background: rgba(255,255,255,0.06);
            margin: 12px 0;
        }

        /* Main content */
        .admin-main {
            flex: 1;
            padding: 28px 32px;
            min-width: 0;
        }

        /* Scrollbar */
        .admin-sidebar::-webkit-scrollbar { width: 4px; }
        .admin-sidebar::-webkit-scrollbar-track { background: transparent; }
        .admin-sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 2px; }
    </style>
</head>
<body>

    <div class="admin-orb orb-a"></div>
    <div class="admin-orb orb-b"></div>
    <div class="admin-orb orb-c"></div>
    <div class="admin-grid-bg"></div>

    <div class="admin-wrapper">

        {{-- Topbar --}}
        <header class="admin-topbar">
            <div style="display:flex;align-items:center;">
                <a href="{{ route('admin.dashboard') }}" class="topbar-logo">
                    <img src="{{ asset('images/logoAcaduxe.png') }}" alt="Acaduxe" />
                </a>
                <span class="topbar-badge">Admin</span>
            </div>

            <div class="topbar-right">
                {{-- Language switcher --}}
                <div class="topbar-lang">
                    <x-language-switcher />
                </div>

                {{-- Avatar --}}
                <div class="relative" x-data="{ open: false }">
                    <div class="topbar-avatar" @click="open = !open">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div x-show="open" @click.outside="open = false"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         style="display:none;position:absolute;right:0;top:calc(100% + 8px);background:rgba(15,10,30,0.97);border:0.5px solid rgba(255,255,255,0.12);border-radius:12px;padding:6px;min-width:180px;backdrop-filter:blur(20px);box-shadow:0 20px 60px rgba(0,0,0,0.5);">
                        <div style="padding:8px 12px;border-bottom:0.5px solid rgba(255,255,255,0.07);margin-bottom:4px;">
                            <div style="font-size:13px;font-weight:500;color:#fff;">{{ Auth::user()->name }}</div>
                            <div style="font-size:11px;color:rgba(255,255,255,0.35);">{{ Auth::user()->email }}</div>
                        </div>
                        <a href="{{ route('profile.edit') }}" style="display:block;padding:8px 12px;border-radius:8px;font-size:13px;color:rgba(255,255,255,0.6);text-decoration:none;transition:background 0.15s;" onmouseover="this.style.background='rgba(255,255,255,0.07)'" onmouseout="this.style.background='transparent'">
                            Profil
                        </a>
                        <a href="{{ route('dashboard') }}" style="display:block;padding:8px 12px;border-radius:8px;font-size:13px;color:rgba(255,255,255,0.6);text-decoration:none;transition:background 0.15s;" onmouseover="this.style.background='rgba(255,255,255,0.07)'" onmouseout="this.style.background='transparent'">
                            Vue étudiant
                        </a>
                        <div style="height:0.5px;background:rgba(255,255,255,0.07);margin:4px 0;"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" style="width:100%;text-align:left;padding:8px 12px;border-radius:8px;font-size:13px;color:#f87171;background:none;border:none;cursor:pointer;font-family:'DM Sans',sans-serif;transition:background 0.15s;" onmouseover="this.style.background='rgba(239,68,68,0.1)'" onmouseout="this.style.background='transparent'">
                                Déconnexion
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <div class="admin-body">

            {{-- Sidebar --}}
            <aside class="admin-sidebar">

                <div class="sidebar-section-label">Principal</div>

                <a href="{{ route('admin.dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <div class="sidebar-icon">📊</div>
                    {{ __('Dashboard') }}
                </a>

                <a href="{{ route('admin.users.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <div class="sidebar-icon">👥</div>
                    {{ __('Users Management') }}
                </a>

                <div class="sidebar-section-label">Académique</div>

                <a href="{{ route('admin.survey.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.survey.*') ? 'active' : '' }}">
                    <div class="sidebar-icon">📝</div>
                    {{ __('Survey Control') }}
                </a>

                <a href="{{ route('admin.academic.grades') }}"
                   class="sidebar-link {{ request()->routeIs('admin.academic.*') ? 'active' : '' }}">
                    <div class="sidebar-icon">📚</div>
                    {{ __('Academic Logic') }}
                </a>

                <a href="{{ route('admin.analytics.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.analytics.*') ? 'active' : '' }}">
                    <div class="sidebar-icon">📈</div>
                    {{ __('Analytics') }}
                </a>

                <div class="sidebar-section-label">Système</div>

                <a href="{{ route('admin.monetization.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.monetization.*') ? 'active' : '' }}">
                    <div class="sidebar-icon">💰</div>
                    {{ __('Monetization') }}
                </a>

                <a href="{{ route('admin.notifications.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
                    <div class="sidebar-icon">🔔</div>
                    {{ __('Notifications') }}
                </a>

                <a href="{{ route('admin.security.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.security.*') ? 'active' : '' }}">
                    <div class="sidebar-icon">🔒</div>
                    {{ __('Security') }}
                </a>

                @if(Route::has('admin.logs.index'))
                <a href="{{ route('admin.logs.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.logs.*') ? 'active' : '' }}">
                    <div class="sidebar-icon">🗂️</div>
                    {{ __('Logs & Monitoring') }}
                </a>
                @endif

            </aside>

            {{-- Contenu --}}
            <main class="admin-main">
                {{ $slot }}
            </main>

        </div>
    </div>

</body>
</html>