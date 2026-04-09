<x-guest-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap');

        * { box-sizing: border-box; margin: 0; padding: 0; }

        .bg-orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
            z-index: 0;
        }
        .orb1 { width: 400px; height: 400px; background: #3b1fa8; top: -100px; left: -100px; opacity: 0.4; animation: drift1 8s ease-in-out infinite alternate; }
        .orb2 { width: 300px; height: 300px; background: #0d9488; bottom: -80px; right: -60px; opacity: 0.3; animation: drift2 10s ease-in-out infinite alternate; }
        .orb3 { width: 200px; height: 200px; background: #7c3aed; top: 50%; left: 50%; transform: translate(-50%,-50%); opacity: 0.15; animation: pulse 5s ease-in-out infinite; }

        @keyframes drift1 { from { transform: translate(0,0); } to { transform: translate(30px, 20px); } }
        @keyframes drift2 { from { transform: translate(0,0); } to { transform: translate(-20px, 15px); } }
        @keyframes pulse { 0%,100% { transform: translate(-50%,-50%) scale(1); } 50% { transform: translate(-50%,-50%) scale(1.3); } }

        .card {
            background: rgba(255,255,255,0.04);
            border: 0.5px solid rgba(255,255,255,0.12);
            border-radius: 20px;
            padding: 48px 44px;
            width: 100%;
            max-width: 420px;
            backdrop-filter: blur(24px);
            position: relative;
            z-index: 1;
            margin: 40px 20px;
            animation: slideUp 0.7s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 20px;
            background: linear-gradient(135deg, rgba(124,58,237,0.12) 0%, transparent 60%);
            pointer-events: none;
        }

        .logo-wrap {
            display: flex;
            justify-content: center;
            margin-bottom: 32px;
            animation: slideUp 0.7s 0.1s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .logo-wrap img {
            height: 64px;
            width: auto;
            object-fit: contain;
            mix-blend-mode: lighten;
            filter: drop-shadow(0 0 20px rgba(124,58,237,0.4));
        }

        .mail-wrap {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
            animation: slideUp 0.7s 0.12s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .mail-icon {
            width: 52px; height: 52px;
            background: rgba(234,179,8,0.12);
            border: 0.5px solid rgba(234,179,8,0.35);
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            animation: bounce 2s ease-in-out infinite;
        }

        @keyframes bounce {
            0%,100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        .mail-icon svg {
            width: 26px; height: 26px;
            stroke: #fde047;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .headline {
            font-family: 'Syne', sans-serif;
            font-size: 26px;
            font-weight: 700;
            color: #fff;
            letter-spacing: -0.5px;
            margin-bottom: 6px;
            animation: slideUp 0.7s 0.15s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .subline {
            font-size: 14px;
            color: rgba(255,255,255,0.45);
            margin-bottom: 28px;
            line-height: 1.7;
            animation: slideUp 0.7s 0.2s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .alert-success {
            background: rgba(13,148,136,0.12);
            border: 0.5px solid rgba(13,148,136,0.35);
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13px;
            color: #5eead4;
            margin-bottom: 22px;
            line-height: 1.5;
            animation: fadeIn 0.3s ease;
        }
        @keyframes fadeIn { from { opacity:0; transform: translateY(-6px); } to { opacity:1; transform: none; } }

        .actions-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 28px;
            gap: 12px;
            animation: slideUp 0.7s 0.25s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .logout-btn {
            background: none;
            border: none;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            color: rgba(255,255,255,0.35);
            cursor: pointer;
            text-decoration: underline;
            transition: color 0.2s;
            padding: 0;
        }
        .logout-btn:hover { color: rgba(255,255,255,0.65); }

        .spinner {
            display: inline-block;
            width: 16px; height: 16px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
            vertical-align: middle;
            margin-right: 8px;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>

    {{-- Orbes d'arrière-plan --}}
    <div class="bg-orb orb1"></div>
    <div class="bg-orb orb2"></div>
    <div class="bg-orb orb3"></div>

    <div class="card">

        {{-- Logo Acaduxe --}}
        <div class="logo-wrap">
            <img src="logoAcaduxe.png" alt="Acaduxe" />
        </div>

        {{-- Icône email --}}
        <div class="mail-wrap">
            <div class="mail-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                    <polyline points="22,6 12,13 2,6"/>
                </svg>
            </div>
        </div>

        <div class="headline">Vérifiez votre email.</div>
        <div class="subline">{{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}</div>

        {{-- Confirmation renvoi --}}
        @if (session('status') == 'verification-link-sent')
            <div class="alert-success">
                {{ __('A new verification link has been sent to the email address you provided during registration.') }}
            </div>
        @endif

        <div class="actions-row">

            {{-- Renvoyer l'email --}}
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <x-primary-button id="btn-resend">
                    <span id="btn-text">{{ __('Resend Verification Email') }}</span>
                </x-primary-button>
            </form>

            {{-- Déconnexion --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    {{ __('Log Out') }}
                </button>
            </form>

        </div>

    </div>

    <script>
        const resendForm = document.querySelector('form');
        const btn = document.getElementById('btn-resend');
        const txt = document.getElementById('btn-text');

        resendForm.addEventListener('submit', function () {
            txt.innerHTML = '<span class="spinner"></span> Envoi...';
            btn.disabled = true;
        });
    </script>

</x-guest-layout>