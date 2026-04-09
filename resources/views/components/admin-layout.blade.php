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
        .bg-white, .bg-gray-100, .bg-gray-50,
        .bg-gray-800, .bg-gray-900, .min-h-screen,
        [class*="bg-white"], [class*="bg-gray"] {
            background: transparent !important;
            background-color: transparent !important;
        }

        /* Orbes animées */
        .admin-orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(100px);
            pointer-events: none;
            z-index: 0;
        }
        .orb-a { width:600px; height:600px; background:#2d1b69; top:-200px; left:-100px; opacity:0.45; animation:oa 12s ease-in-out infinite alternate; }
        .orb-b { width:400px; height:400px; background:#0d6e6e; bottom:-100px; right:200px; opacity:0.3; animation:ob 10s ease-in-out infinite alternate; }
        .orb-c { width:300px; height:300px; background:#4c1d95; top:40%; right:-50px; opacity:0.2; animation:oc 8s ease-in-out infinite alternate; }
        @keyframes oa { from{transform:translate(0,0);} to{transform:translate(30px,20px);} }
        @keyframes ob { from{transform:translate(0,0);} to{transform:translate(-20px,15px);} }
        @keyframes oc { from{transform:translate(0,0);} to{transform:translate(10px,-20px);} }

        /* Grille de fond */
        .admin-grid-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            background-image:
                linear-gradient(rgba(124,58,237,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(124,58,237,0.03) 1px, transparent 1px);
            background-size: 48px 48px;
        }

        /* Wrapper global */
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

        .topbar-left { display:flex; align-items:center; gap:10px; }

        .topbar-logo img {
            height: 34px; width: auto;
            mix-blend-mode: lighten;
            filter: drop-shadow(0 0 12px rgba(124,58,237,0.5));
        }

        .topbar-badge {
            background: rgba(124,58,237,0.15);
            border: 0.5px solid rgba(124,58,237,0.35);
            border-radius: 6px;
            padding: 3px 10px;
            font-size: 11px; font-weight: 600;
            color: #a78bfa;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .topbar-right { display:flex; align-items:center; gap:12px; }

        .topbar-avatar {
            width: 34px; height: 34px;
            background: linear-gradient(135deg, #7c3aed, #0d9488);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 600; color: #fff;
            cursor: pointer;
            transition: transform 0.2s;
            position: relative;
        }
        .topbar-avatar:hover { transform: scale(1.05); }

        .avatar-dropdown {
            position: absolute;
            right: 0; top: calc(100% + 8px);
            background: rgba(15,10,30,0.97);
            border: 0.5px solid rgba(255,255,255,0.12);
            border-radius: 12px;
            padding: 6px;
            min-width: 180px;
            backdrop-filter: blur(20px);
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
            display: none;
            z-index: 200;
        }
        .avatar-dropdown.open { display: block; }

        .dropdown-info {
            padding: 8px 12px;
            border-bottom: 0.5px solid rgba(255,255,255,0.07);
            margin-bottom: 4px;
        }
        .dropdown-info .d-name { font-size:13px; font-weight:500; color:#fff; }
        .dropdown-info .d-email { font-size:11px; color:rgba(255,255,255,0.35); }

        .dropdown-item {
            display: block;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 13px;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            transition: background 0.15s;
            cursor: pointer;
            width: 100%;
            text-align: left;
            background: none;
            border: none;
            font-family: 'DM Sans', sans-serif;
        }
        .dropdown-item:hover { background: rgba(255,255,255,0.07); color: #fff; }
        .dropdown-item.danger:hover { background: rgba(239,68,68,0.1); color: #f87171; }
        .dropdown-sep { height:0.5px; background:rgba(255,255,255,0.07); margin:4px 0; }

        /* Layout body */
        .admin-body { display:flex; flex:1; }

        /* Sidebar */
        .admin-sidebar {
            width: 240px;
            min-height: calc(100vh - 64px);
            background: rgba(255,255,255,0.02);
            border-right: 0.5px solid rgba(255,255,255,0.06);
            padding: 20px 12px;
            flex-shrink: 0;
            position: sticky;
            top: 64px;
            height: calc(100vh - 64px);
            overflow-y: auto;
        }

        .sidebar-section {
            font-size: 10px; font-weight: 600;
            color: rgba(255,255,255,0.2);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 0 10px;
            margin: 18px 0 6px;
        }
        .sidebar-section:first-child { margin-top: 0; }

        .sidebar-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 10px;
            border-radius: 10px;
            font-size: 13.5px;
            color: rgba(255,255,255,0.45);
            text-decoration: none;
            transition: background 0.15s, color 0.15s;
            margin-bottom: 2px;
        }
        .sidebar-link:hover { background: rgba(255,255,255,0.06); color: rgba(255,255,255,0.85); }
        .sidebar-link.active {
            background: rgba(124,58,237,0.18);
            color: #c4b5fd;
            border: 0.5px solid rgba(124,58,237,0.25);
        }

        .s-icon {
            width: 28px; height: 28px;
            border-radius: 7px;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; flex-shrink: 0;
        }
        .sidebar-link.active .s-icon { background: rgba(124,58,237,0.2); }

        .sidebar-sep { height:0.5px; background:rgba(255,255,255,0.05); margin:10px 0; }

        /* Main */
        .admin-main { flex:1; padding:28px 32px; min-width:0; }

        /* Scrollbar sidebar */
        .admin-sidebar::-webkit-scrollbar { width:3px; }
        .admin-sidebar::-webkit-scrollbar-thumb { background:rgba(255,255,255,0.08); border-radius:2px; }
    </style>
</head>
<body>

    {{-- Fond animé --}}
    <div class="admin-orb orb-a"></div>
    <div class="admin-orb orb-b"></div>
    <div class="admin-orb orb-c"></div>
    <div class="admin-grid-bg"></div>

    <div class="admin-wrapper">

        {{-- Topbar --}}
        <header class="admin-topbar">
            <div class="topbar-left">
                <a href="{{ route('admin.dashboard') }}" class="topbar-logo">
                    <img src="{{ asset('images/logoAcaduxe.png') }}" alt="Acaduxe" />
                </a>
                <span class="topbar-badge">Admin</span>
            </div>

            <div class="topbar-right">

                {{-- Language switcher --}}
                <x-language-switcher />

                {{-- Avatar + dropdown --}}
                <div style="position:relative;">
                    <div class="topbar-avatar" onclick="toggleDropdown()">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="avatar-dropdown" id="avatarDropdown">
                        <div class="dropdown-info">
                            <div class="d-name">{{ Auth::user()->name }}</div>
                            <div class="d-email">{{ Auth::user()->email }}</div>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="dropdown-item">Profil</a>
                        <a href="{{ route('dashboard') }}" class="dropdown-item">Vue étudiant</a>
                        <div class="dropdown-sep"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item danger">Déconnexion</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <div class="admin-body">

            {{-- Sidebar --}}
            <aside class="admin-sidebar">

                <div class="sidebar-section">Principal</div>

                <a href="{{ route('admin.dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <div class="s-icon">📊</div> {{ __('Dashboard') }}
                </a>

                <a href="{{ route('admin.users.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <div class="s-icon">👥</div> {{ __('Users Management') }}
                </a>

                <div class="sidebar-section">Académique</div>

                <a href="{{ route('admin.survey.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.survey.*') ? 'active' : '' }}">
                    <div class="s-icon">📝</div> {{ __('Survey Control') }}
                </a>

                <a href="{{ route('admin.academic.grades') }}"
                   class="sidebar-link {{ request()->routeIs('admin.academic.*') ? 'active' : '' }}">
                    <div class="s-icon">📚</div> {{ __('Academic Logic') }}
                </a>

                <a href="{{ route('admin.analytics.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.analytics.*') ? 'active' : '' }}">
                    <div class="s-icon">📈</div> {{ __('Analytics') }}
                </a>

                <div class="sidebar-section">Système</div>

                <a href="{{ route('admin.monetization.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.monetization.*') ? 'active' : '' }}">
                    <div class="s-icon">💰</div> {{ __('Monetization') }}
                </a>

                <a href="{{ route('admin.notifications.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
                    <div class="s-icon">🔔</div> {{ __('Notifications') }}
                </a>

                <a href="{{ route('admin.security.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.security.*') ? 'active' : '' }}">
                    <div class="s-icon">🔒</div> {{ __('Security') }}
                </a>

                @if(Route::has('admin.logs.index'))
                <a href="{{ route('admin.logs.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.logs.*') ? 'active' : '' }}">
                    <div class="s-icon">🗂️</div> {{ __('Logs') }}
                </a>
                @endif

            </aside>

            {{-- Contenu principal --}}
            <main class="admin-main">
                {{ $slot }}
            </main>

        </div>
    </div>

    <script>
        function toggleDropdown() {
            const d = document.getElementById('avatarDropdown');
            d.classList.toggle('open');
        }
        document.addEventListener('click', function(e) {
            const d = document.getElementById('avatarDropdown');
            if (!e.target.closest('.topbar-avatar') && !e.target.closest('.avatar-dropdown')) {
                d.classList.remove('open');
            }
        });
    </script>

</body>
</html>