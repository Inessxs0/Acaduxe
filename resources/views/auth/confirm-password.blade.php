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

        .shield-wrap {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
            animation: slideUp 0.7s 0.12s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .shield-icon {
            width: 52px; height: 52px;
            background: rgba(124,58,237,0.15);
            border: 0.5px solid rgba(124,58,237,0.35);
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
        }

        .shield-icon svg {
            width: 26px; height: 26px;
            stroke: #a78bfa;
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
            margin-bottom: 36px;
            line-height: 1.6;
            animation: slideUp 0.7s 0.2s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .field {
            margin-bottom: 18px;
            animation: slideUp 0.7s 0.25s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .field label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            color: rgba(255,255,255,0.55);
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 8px;
        }

        .field input {
            width: 100%;
            background: rgba(255,255,255,0.06);
            border: 0.5px solid rgba(255,255,255,0.14);
            border-radius: 10px;
            padding: 13px 16px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: #fff;
            outline: none;
            transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
        }
        .field input::placeholder { color: rgba(255,255,255,0.25); }
        .field input:focus {
            border-color: rgba(124,58,237,0.7);
            background: rgba(124,58,237,0.08);
            box-shadow: 0 0 0 3px rgba(124,58,237,0.15);
        }

        .footer-row {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            margin-top: 28px;
            animation: slideUp 0.7s 0.3s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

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

        {{-- Icône bouclier --}}
        <div class="shield-wrap">
            <div class="shield-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <polyline points="9,12 11,14 15,10"/>
                </svg>
            </div>
        </div>

        <div class="headline">Zone sécurisée.</div>
        <div class="subline">{{ __('This is a secure area of the application. Please confirm your password before continuing.') }}</div>

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            {{-- Mot de passe --}}
            <div class="field">
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="block mt-1 w-full"
                    type="password" name="password"
                    required autocomplete="current-password"
                    placeholder="••••••••" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="footer-row">
                <x-primary-button id="btn-submit">
                    <span id="btn-text">{{ __('Confirm') }}</span>
                </x-primary-button>
            </div>

        </form>

    </div>

    <script>
        const form = document.querySelector('form');
        const btn = document.getElementById('btn-submit');
        const txt = document.getElementById('btn-text');

        @if ($errors->any())
            btn.disabled = false;
        @endif

        form.addEventListener('submit', function () {
            txt.innerHTML = '<span class="spinner"></span> Vérification...';
            btn.disabled = true;
        });
    </script>

</x-guest-layout>