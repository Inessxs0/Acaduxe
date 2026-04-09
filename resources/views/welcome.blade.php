<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Acaduxe — Éducation et Réussite Académique</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --purple: #7c3aed;
            --teal: #0d9488;
            --purple-soft: rgba(124,58,237,0.15);
            --teal-soft: rgba(13,148,136,0.15);
        }

        html, body {
            min-height: 100vh;
            background: #0a0a0f;
            color: #fff;
            font-family: 'DM Sans', sans-serif;
            overflow-x: hidden;
        }

        /* ── Orbes ── */
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(90px);
            pointer-events: none;
            z-index: 0;
        }
        .orb1 { width: 600px; height: 600px; background: #3b1fa8; top: -200px; left: -200px; opacity: 0.35; animation: drift1 10s ease-in-out infinite alternate; }
        .orb2 { width: 500px; height: 500px; background: #0d9488; bottom: -150px; right: -150px; opacity: 0.25; animation: drift2 12s ease-in-out infinite alternate; }
        .orb3 { width: 300px; height: 300px; background: #7c3aed; top: 40%; left: 40%; opacity: 0.1; animation: pulse-orb 6s ease-in-out infinite; }

        @keyframes drift1 { from { transform: translate(0,0) scale(1); } to { transform: translate(40px, 30px) scale(1.05); } }
        @keyframes drift2 { from { transform: translate(0,0) scale(1); } to { transform: translate(-30px, -20px) scale(1.08); } }
        @keyframes pulse-orb { 0%,100% { transform: translate(-50%,-50%) scale(1); opacity: 0.1; } 50% { transform: translate(-50%,-50%) scale(1.4); opacity: 0.18; } }

        /* ── Particules flottantes ── */
        .particles {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }
        .particle {
            position: absolute;
            border-radius: 50%;
            animation: float-up linear infinite;
            opacity: 0;
        }
        @keyframes float-up {
            0% { transform: translateY(100vh) scale(0); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 0.6; }
            100% { transform: translateY(-10vh) scale(1); opacity: 0; }
        }

        /* ── Grille de fond ── */
        .grid-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            background-image:
                linear-gradient(rgba(124,58,237,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(124,58,237,0.04) 1px, transparent 1px);
            background-size: 60px 60px;
            animation: grid-move 20s linear infinite;
        }
        @keyframes grid-move { from { background-position: 0 0; } to { background-position: 60px 60px; } }

        /* ── Layout ── */
        .page-wrapper {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── Navbar ── */
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 48px;
            background: rgba(255,255,255,0.02);
            border-bottom: 0.5px solid rgba(255,255,255,0.06);
            backdrop-filter: blur(20px);
            position: sticky;
            top: 0;
            z-index: 100;
            animation: slideDown 0.6s cubic-bezier(0.22,1,0.36,1) both;
        }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }

        .navbar-logo img {
            height: 40px;
            width: auto;
            mix-blend-mode: lighten;
            filter: drop-shadow(0 0 16px rgba(124,58,237,0.5));
        }

        .navbar-links {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-ghost {
            padding: 8px 20px;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: rgba(255,255,255,0.65);
            text-decoration: none;
            border: none;
            background: transparent;
            cursor: pointer;
            transition: color 0.2s, background 0.2s;
        }
        .btn-ghost:hover { color: #fff; background: rgba(255,255,255,0.06); }

        .btn-outline {
            padding: 8px 20px;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            border: 0.5px solid rgba(255,255,255,0.18);
            background: rgba(255,255,255,0.04);
            cursor: pointer;
            transition: background 0.2s, border-color 0.2s, color 0.2s;
        }
        .btn-outline:hover { background: rgba(255,255,255,0.09); border-color: rgba(255,255,255,0.3); color: #fff; }

        .btn-primary {
            padding: 8px 20px;
            border-radius: 10px;
            font-family: 'Syne', sans-serif;
            font-size: 14px;
            font-weight: 600;
            color: #fff;
            text-decoration: none;
            border: none;
            background: linear-gradient(135deg, #7c3aed, #5b21b6);
            cursor: pointer;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 24px rgba(124,58,237,0.4); }

        /* ── Hero ── */
        .hero {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 80px 24px 60px;
            position: relative;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(124,58,237,0.12);
            border: 0.5px solid rgba(124,58,237,0.35);
            border-radius: 100px;
            padding: 6px 16px;
            font-size: 13px;
            color: #a78bfa;
            margin-bottom: 32px;
            animation: slideUp 0.7s 0.2s cubic-bezier(0.22,1,0.36,1) both;
        }
        .hero-badge-dot {
            width: 6px; height: 6px;
            background: #7c3aed;
            border-radius: 50%;
            animation: blink 2s ease-in-out infinite;
        }
        @keyframes blink { 0%,100% { opacity: 1; } 50% { opacity: 0.3; } }

        .hero-title {
            font-family: 'Syne', sans-serif;
            font-size: clamp(42px, 7vw, 80px);
            font-weight: 800;
            line-height: 1.05;
            letter-spacing: -2px;
            color: #fff;
            margin-bottom: 24px;
            animation: slideUp 0.7s 0.3s cubic-bezier(0.22,1,0.36,1) both;
        }

        .hero-title .gradient-text {
            background: linear-gradient(135deg, #a78bfa, #5eead4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-sub {
            font-size: 18px;
            color: rgba(255,255,255,0.5);
            max-width: 560px;
            line-height: 1.7;
            margin-bottom: 48px;
            animation: slideUp 0.7s 0.4s cubic-bezier(0.22,1,0.36,1) both;
        }

        .hero-cta {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            justify-content: center;
            animation: slideUp 0.7s 0.5s cubic-bezier(0.22,1,0.36,1) both;
        }

        .btn-cta-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 14px 32px;
            border-radius: 12px;
            font-family: 'Syne', sans-serif;
            font-size: 16px;
            font-weight: 600;
            color: #fff;
            text-decoration: none;
            background: linear-gradient(135deg, #7c3aed, #0d9488);
            border: none;
            cursor: pointer;
            transition: transform 0.15s, box-shadow 0.2s;
            position: relative;
            overflow: hidden;
        }
        .btn-cta-primary::after {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(255,255,255,0);
            transition: background 0.2s;
        }
        .btn-cta-primary:hover { transform: translateY(-2px); box-shadow: 0 12px 40px rgba(124,58,237,0.45); }
        .btn-cta-primary:hover::after { background: rgba(255,255,255,0.07); }

        .btn-cta-ghost {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 14px 32px;
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 16px;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            background: rgba(255,255,255,0.04);
            border: 0.5px solid rgba(255,255,255,0.12);
            cursor: pointer;
            transition: background 0.2s, color 0.2s, border-color 0.2s;
        }
        .btn-cta-ghost:hover { background: rgba(255,255,255,0.08); color: #fff; border-color: rgba(255,255,255,0.25); }

        /* ── Stats animées ── */
        .stats-row {
            display: flex;
            align-items: center;
            gap: 48px;
            margin-top: 64px;
            flex-wrap: wrap;
            justify-content: center;
            animation: slideUp 0.7s 0.6s cubic-bezier(0.22,1,0.36,1) both;
        }

        .stat-item { text-align: center; }
        .stat-number {
            font-family: 'Syne', sans-serif;
            font-size: 32px;
            font-weight: 700;
            color: #fff;
            line-height: 1;
        }
        .stat-number span { color: #a78bfa; }
        .stat-label {
            font-size: 13px;
            color: rgba(255,255,255,0.35);
            margin-top: 4px;
        }
        .stat-divider {
            width: 1px;
            height: 40px;
            background: rgba(255,255,255,0.1);
        }

        /* ── Carte flottante animée ── */
        .floating-card {
            position: absolute;
            background: rgba(255,255,255,0.05);
            border: 0.5px solid rgba(255,255,255,0.1);
            border-radius: 14px;
            padding: 14px 18px;
            backdrop-filter: blur(20px);
            font-size: 13px;
            color: rgba(255,255,255,0.75);
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 10px;
            pointer-events: none;
        }
        .floating-card .fc-icon {
            width: 32px; height: 32px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
        }
        .fc-green { background: rgba(16,185,129,0.15); }
        .fc-purple { background: rgba(124,58,237,0.15); }
        .fc-amber { background: rgba(234,179,8,0.15); }

        .card-1 { top: 20%; left: 5%; animation: float1 5s ease-in-out infinite; }
        .card-2 { top: 30%; right: 4%; animation: float2 6s ease-in-out infinite; }
        .card-3 { bottom: 25%; left: 6%; animation: float3 7s ease-in-out infinite; }

        @keyframes float1 { 0%,100% { transform: translateY(0px) rotate(-1deg); } 50% { transform: translateY(-12px) rotate(1deg); } }
        @keyframes float2 { 0%,100% { transform: translateY(0px) rotate(1deg); } 50% { transform: translateY(-16px) rotate(-1deg); } }
        @keyframes float3 { 0%,100% { transform: translateY(0px) rotate(0deg); } 50% { transform: translateY(-10px) rotate(2deg); } }

        /* ── Section Features ── */
        .section {
            padding: 80px 48px;
            max-width: 1100px;
            margin: 0 auto;
            width: 100%;
        }

        .section-label {
            font-size: 12px;
            font-weight: 500;
            color: #a78bfa;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 12px;
            text-align: center;
        }

        .section-title {
            font-family: 'Syne', sans-serif;
            font-size: clamp(28px, 4vw, 42px);
            font-weight: 700;
            color: #fff;
            text-align: center;
            margin-bottom: 16px;
            letter-spacing: -1px;
        }

        .section-sub {
            font-size: 16px;
            color: rgba(255,255,255,0.4);
            text-align: center;
            max-width: 500px;
            margin: 0 auto 56px;
            line-height: 1.7;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .feature-card {
            background: rgba(255,255,255,0.03);
            border: 0.5px solid rgba(255,255,255,0.08);
            border-radius: 18px;
            padding: 32px 28px;
            transition: background 0.2s, border-color 0.2s, transform 0.2s;
            position: relative;
            overflow: hidden;
        }
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(124,58,237,0.4), transparent);
            opacity: 0;
            transition: opacity 0.3s;
        }
        .feature-card:hover { background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.15); transform: translateY(-4px); }
        .feature-card:hover::before { opacity: 1; }

        .feature-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 20px;
        }
        .feature-icon svg { width: 22px; height: 22px; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .fi-purple { background: rgba(124,58,237,0.15); border: 0.5px solid rgba(124,58,237,0.3); }
        .fi-purple svg { stroke: #a78bfa; }
        .fi-teal { background: rgba(13,148,136,0.15); border: 0.5px solid rgba(13,148,136,0.3); }
        .fi-teal svg { stroke: #5eead4; }
        .fi-amber { background: rgba(234,179,8,0.12); border: 0.5px solid rgba(234,179,8,0.25); }
        .fi-amber svg { stroke: #fde047; }
        .fi-blue { background: rgba(59,130,246,0.12); border: 0.5px solid rgba(59,130,246,0.25); }
        .fi-blue svg { stroke: #60a5fa; }

        .feature-title {
            font-family: 'Syne', sans-serif;
            font-size: 18px;
            font-weight: 600;
            color: #fff;
            margin-bottom: 10px;
        }

        .feature-desc {
            font-size: 14px;
            color: rgba(255,255,255,0.4);
            line-height: 1.7;
        }

        /* ── Section CTA final ── */
        .cta-section {
            padding: 80px 24px;
            text-align: center;
        }

        .cta-box {
            max-width: 680px;
            margin: 0 auto;
            background: rgba(124,58,237,0.08);
            border: 0.5px solid rgba(124,58,237,0.25);
            border-radius: 24px;
            padding: 60px 48px;
            position: relative;
            overflow: hidden;
        }
        .cta-box::before {
            content: '';
            position: absolute;
            top: -80px; left: 50%;
            transform: translateX(-50%);
            width: 300px; height: 300px;
            background: rgba(124,58,237,0.12);
            border-radius: 50%;
            filter: blur(60px);
            pointer-events: none;
        }

        .cta-box h2 {
            font-family: 'Syne', sans-serif;
            font-size: clamp(28px, 4vw, 40px);
            font-weight: 700;
            color: #fff;
            letter-spacing: -1px;
            margin-bottom: 14px;
        }

        .cta-box p {
            font-size: 16px;
            color: rgba(255,255,255,0.45);
            margin-bottom: 36px;
            line-height: 1.6;
        }

        /* ── Footer ── */
        .footer {
            padding: 24px 48px;
            border-top: 0.5px solid rgba(255,255,255,0.06);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .footer-copy {
            font-size: 13px;
            color: rgba(255,255,255,0.25);
        }

        .footer-links { display: flex; gap: 20px; }
        .footer-links a {
            font-size: 13px;
            color: rgba(255,255,255,0.3);
            text-decoration: none;
            transition: color 0.2s;
        }
        .footer-links a:hover { color: rgba(255,255,255,0.7); }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(32px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .navbar { padding: 16px 20px; }
            .section { padding: 60px 20px; }
            .floating-card { display: none; }
            .footer { padding: 20px; flex-direction: column; align-items: center; text-align: center; }
            .stat-divider { display: none; }
            .cta-box { padding: 40px 24px; }
        }
    </style>
</head>
<body>

    {{-- Fond animé --}}
    <div class="grid-bg"></div>
    <div class="orb orb1"></div>
    <div class="orb orb2"></div>
    <div class="orb orb3"></div>

    {{-- Particules --}}
    <div class="particles" id="particles"></div>

    <div class="page-wrapper">

        {{-- Navbar --}}
        <nav class="navbar">
            <a href="/" class="navbar-logo">
                <img src="logoAcaduxe.png" alt="Acaduxe" />
            </a>

            @if (Route::has('login'))
                <div class="navbar-links">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn-primary">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-ghost">Se connecter</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-primary">Commencer</a>
                        @endif
                    @endauth
                </div>
            @endif
        </nav>

        {{-- Hero --}}
        <section class="hero">

            {{-- Cartes flottantes --}}
            <div class="floating-card card-1">
                <div class="fc-icon fc-green">🎓</div>
                <div>
                    <div style="font-weight:500;color:#fff;font-size:13px;">Profil complété</div>
                    <div style="font-size:11px;color:rgba(255,255,255,0.4);">Il y a 2 minutes</div>
                </div>
            </div>

            <div class="floating-card card-2">
                <div class="fc-icon fc-purple">📊</div>
                <div>
                    <div style="font-weight:500;color:#fff;font-size:13px;">Rapport généré</div>
                    <div style="font-size:11px;color:rgba(255,255,255,0.4);">Orientation recommandée</div>
                </div>
            </div>

            <div class="floating-card card-3">
                <div class="fc-icon fc-amber">⭐</div>
                <div>
                    <div style="font-weight:500;color:#fff;font-size:13px;">Score de compatibilité</div>
                    <div style="font-size:11px;color:rgba(255,255,255,0.4);">92% — Informatique</div>
                </div>
            </div>

            <div class="hero-badge">
                <div class="hero-badge-dot"></div>
                Plateforme d'orientation académique intelligente
            </div>

            <h1 class="hero-title">
                Découvrez votre<br>
                <span class="gradient-text">voie académique</span><br>
                idéale
            </h1>

            <p class="hero-sub">
                Acaduxe analyse votre profil, vos notes et votre personnalité pour vous guider vers les filières qui vous correspondent vraiment.
            </p>

            <div class="hero-cta">
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-cta-primary">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                        Commencer gratuitement
                    </a>
                @endif
                <a href="#features" class="btn-cta-ghost">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M10 15l5-3-5-3v6z" fill="currentColor" stroke="none"/></svg>
                    Découvrir comment ça marche
                </a>
            </div>

            <div class="stats-row">
                <div class="stat-item">
                    <div class="stat-number" id="stat1">0<span>+</span></div>
                    <div class="stat-label">Étudiants orientés</div>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <div class="stat-number" id="stat2">0<span>%</span></div>
                    <div class="stat-label">Taux de satisfaction</div>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <div class="stat-number" id="stat3">0<span>+</span></div>
                    <div class="stat-label">Filières analysées</div>
                </div>
            </div>

        </section>

        {{-- Features --}}
        <div id="features">
            <div class="section">
                <div class="section-label">Fonctionnalités</div>
                <h2 class="section-title">Tout pour réussir votre orientation</h2>
                <p class="section-sub">Une suite complète d'outils conçus pour vous aider à faire les meilleurs choix académiques.</p>

                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon fi-purple">
                            <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </div>
                        <div class="feature-title">Profil personnalisé</div>
                        <div class="feature-desc">Renseignez vos informations académiques, vos résultats et vos préférences pour un profil complet et précis.</div>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon fi-teal">
                            <svg viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                        </div>
                        <div class="feature-title">Test de personnalité</div>
                        <div class="feature-desc">Un questionnaire scientifique analyse vos traits de caractère, vos intérêts et vos aptitudes naturelles.</div>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon fi-amber">
                            <svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                        </div>
                        <div class="feature-title">Analyse des notes</div>
                        <div class="feature-desc">Importez vos bulletins scolaires pour que l'algorithme identifie vos points forts et vos domaines d'excellence.</div>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon fi-blue">
                            <svg viewBox="0 0 24 24"><path d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div class="feature-title">Rapports d'orientation</div>
                        <div class="feature-desc">Recevez un rapport détaillé avec les filières les plus adaptées, classées par score de compatibilité.</div>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon fi-purple">
                            <svg viewBox="0 0 24 24"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                        </div>
                        <div class="feature-title">Suivi de progression</div>
                        <div class="feature-desc">Visualisez votre évolution et comparez vos résultats au fil du temps pour affiner votre projet d'orientation.</div>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon fi-teal">
                            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        </div>
                        <div class="feature-title">Communauté d'étudiants</div>
                        <div class="feature-desc">Échangez avec d'autres étudiants ayant les mêmes profils et bénéficiez de retours d'expérience concrets.</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- CTA Final --}}
        <div class="cta-section">
            <div class="cta-box">
                <h2>Prêt à trouver votre voie ?</h2>
                <p>Rejoignez des milliers d'étudiants qui ont déjà découvert leur orientation idéale grâce à Acaduxe.</p>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-cta-primary" style="display:inline-flex;">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                        Créer mon compte gratuitement
                    </a>
                @endif
            </div>
        </div>

        {{-- Footer --}}
        <footer class="footer">
            <div class="footer-copy">© {{ date('Y') }} Acaduxe — Éducation et Réussite Académique</div>
            <div class="footer-links">
                <a href="#">À propos</a>
                <a href="#">Confidentialité</a>
                <a href="#">Contact</a>
            </div>
        </footer>

    </div>

    <script>
        // Particules flottantes
        const container = document.getElementById('particles');
        const colors = ['rgba(124,58,237,0.6)', 'rgba(13,148,136,0.6)', 'rgba(167,139,250,0.5)', 'rgba(94,234,212,0.5)'];
        for (let i = 0; i < 30; i++) {
            const p = document.createElement('div');
            p.className = 'particle';
            const size = Math.random() * 4 + 2;
            p.style.cssText = `
                width: ${size}px;
                height: ${size}px;
                left: ${Math.random() * 100}%;
                background: ${colors[Math.floor(Math.random() * colors.length)]};
                animation-duration: ${Math.random() * 15 + 10}s;
                animation-delay: ${Math.random() * 10}s;
            `;
            container.appendChild(p);
        }

        // Compteurs animés
        function animateCount(el, target, suffix, duration = 2000) {
            let start = 0;
            const step = target / (duration / 16);
            const timer = setInterval(() => {
                start += step;
                if (start >= target) { start = target; clearInterval(timer); }
                el.innerHTML = Math.floor(start).toLocaleString() + '<span>' + suffix + '</span>';
            }, 16);
        }

        // Démarrer les compteurs quand visible
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    animateCount(document.getElementById('stat1'), 1200, '+');
                    animateCount(document.getElementById('stat2'), 94, '%');
                    animateCount(document.getElementById('stat3'), 150, '+');
                    observer.disconnect();
                }
            });
        }, { threshold: 0.3 });
        observer.observe(document.querySelector('.stats-row'));

        // Scroll smooth
        document.querySelectorAll('a[href^="#"]').forEach(a => {
            a.addEventListener('click', e => {
                e.preventDefault();
                const target = document.querySelector(a.getAttribute('href'));
                if (target) target.scrollIntoView({ behavior: 'smooth' });
            });
        });
    </script>

</body>
</html>