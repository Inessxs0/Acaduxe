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
            animation: slideUp 0.7s 0.2s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .field {
            margin-bottom: 18px;
            animation: slideUp 0.7s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .field:nth-of-type(1) { animation-delay: 0.22s; }
        .field:nth-of-type(2) { animation-delay: 0.27s; }
        .field:nth-of-type(3) { animation-delay: 0.32s; }
        .field:nth-of-type(4) { animation-delay: 0.37s; }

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
            justify-content: space-between;
            margin-top: 28px;
            animation: slideUp 0.7s 0.42s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .already-link {
            font-size: 13px;
            color: rgba(124,58,237,0.85);
            text-decoration: none;
            transition: color 0.2s;
        }
        .already-link:hover { color: #a78bfa; }

        .btn-register {
            background: linear-gradient(135deg, #7c3aed, #5b21b6);
            border: none;
            border-radius: 10px;
            padding: 13px 28px;
            font-family: 'Syne', sans-serif;
            font-size: 15px;
            font-weight: 600;
            color: #fff;
            cursor: pointer;
            letter-spacing: 0.2px;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .btn-register:hover { transform: translateY(-1px); box-shadow: 0 8px 30px rgba(124,58,237,0.45); }
        .btn-register:active { transform: scale(0.99); }
        .btn-register:disabled { opacity: 0.7; cursor: not-allowed; }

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

        <div class="headline">Créer un compte.</div>
        <div class="subline">Rejoignez Acaduxe dès maintenant</div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            {{-- Nom --}}
            <div class="field">
                <x-input-label for="name" :value="__('Name')" />
                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name"
                    :value="old('name')" required autofocus autocomplete="name"
                    placeholder="Votre nom complet" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            {{-- Email --}}
            <div class="field">
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email"
                    :value="old('email')" required autocomplete="username"
                    placeholder="vous@exemple.com" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            {{-- Mot de passe --}}
            <div class="field">
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="block mt-1 w-full"
                    type="password" name="password"
                    required autocomplete="new-password"
                    placeholder="••••••••" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            {{-- Confirmation mot de passe --}}
            <div class="field">
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                <x-text-input id="password_confirmation" class="block mt-1 w-full"
                    type="password" name="password_confirmation"
                    required autocomplete="new-password"
                    placeholder="••••••••" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            {{-- Actions --}}
            <div class="footer-row">
                <a class="already-link" href="{{ route('login') }}">
                    {{ __('Already registered?') }}
                </a>

                <x-primary-button id="btn-submit" onclick="handleRegister(this)">
                    <span id="btn-text">{{ __('Register') }}</span>
                </x-primary-button>
            </div>

        </form>

    </div>

    <script>
        const form = document.querySelector('form');
        const btn = document.getElementById('btn-submit');
        const txt = document.getElementById('btn-text');

        // Si la page revient avec des erreurs Laravel, le bouton reste actif
        @if ($errors->any())
            btn.disabled = false;
        @endif

        form.addEventListener('submit', function () {
            txt.innerHTML = '<span class="spinner"></span> Création...';
            btn.disabled = true;
        });
    </script>

</x-guest-layout>