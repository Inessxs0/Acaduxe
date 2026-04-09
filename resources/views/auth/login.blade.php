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
            /* Le logo a un fond noir, on le rend transparent */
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

        .field { margin-bottom: 18px; animation: slideUp 0.7s cubic-bezier(0.22, 1, 0.36, 1) both; }
        .field:nth-of-type(1) { animation-delay: 0.25s; }
        .field:nth-of-type(2) { animation-delay: 0.3s; }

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

        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
            animation: slideUp 0.7s 0.35s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .check-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: rgba(255,255,255,0.45);
            cursor: pointer;
        }

        .custom-check {
            width: 16px; height: 16px;
            border: 0.5px solid rgba(255,255,255,0.25);
            border-radius: 4px;
            background: rgba(255,255,255,0.06);
            display: flex; align-items: center; justify-content: center;
            transition: all 0.15s;
            flex-shrink: 0;
        }
        .custom-check svg { width: 10px; height: 10px; display: none; }
        .custom-check.checked { background: #7c3aed; border-color: #7c3aed; }
        .custom-check.checked svg { display: block; }

        .forgot {
            font-size: 13px;
            color: rgba(124,58,237,0.85);
            text-decoration: none;
            transition: color 0.2s;
        }
        .forgot:hover { color: #a78bfa; }

        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, #7c3aed, #5b21b6);
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-family: 'Syne', sans-serif;
            font-size: 15px;
            font-weight: 600;
            color: #fff;
            cursor: pointer;
            letter-spacing: 0.2px;
            transition: transform 0.15s, box-shadow 0.15s;
            animation: slideUp 0.7s 0.4s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .btn-login:hover { transform: translateY(-1px); box-shadow: 0 8px 30px rgba(124,58,237,0.45); }
        .btn-login:active { transform: scale(0.99); }
        .btn-login:disabled { opacity: 0.7; cursor: not-allowed; }

        .footer-text {
            text-align: center;
            font-size: 13px;
            color: rgba(255,255,255,0.35);
            margin-top: 22px;
            animation: slideUp 0.7s 0.5s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .footer-text a { color: rgba(124,58,237,0.85); text-decoration: none; }
        .footer-text a:hover { color: #a78bfa; }

        .alert-success {
            background: rgba(13,148,136,0.12);
            border: 0.5px solid rgba(13,148,136,0.35);
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13px;
            color: #5eead4;
            margin-bottom: 22px;
            animation: fadeIn 0.3s ease;
        }
        @keyframes fadeIn { from { opacity:0; transform: translateY(-6px); } to { opacity:1; transform: none; } }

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

        <div class="headline">Bon retour.</div>
        <div class="subline">Connectez-vous à votre espace</div>

        {{-- Statut session --}}
        <x-auth-session-status class="mb-4" :status="session('status')" />

        @if (session('status'))
            <div class="alert-success">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Email --}}
            <div class="field">
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email"
                    :value="old('email')" required autofocus autocomplete="username"
                    placeholder="vous@exemple.com" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            {{-- Mot de passe --}}
            <div class="field">
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="block mt-1 w-full"
                    type="password" name="password"
                    required autocomplete="current-password"
                    placeholder="••••••••" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            {{-- Remember me + Forgot password --}}
            <div class="remember-row">
                <label class="check-label" onclick="toggleCheck()">
                    <div class="custom-check" id="chk">
                        <svg viewBox="0 0 12 12" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="2,6 5,9 10,3"/>
                        </svg>
                    </div>
                    <input type="checkbox" name="remember" id="remember_me" style="display:none;">
                    <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="forgot" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
            </div>

            {{-- Submit --}}
            <div class="flex items-center justify-end mt-4">
                <x-primary-button id="btn-submit" onclick="handleLogin(this)">
                    <span id="btn-text">{{ __('Log in') }}</span>
                </x-primary-button>
            </div>

        </form>

        <div class="footer-text">
            Pas encore de compte ?
            @if (Route::has('register'))
                <a href="{{ route('register') }}">Créer un compte</a>
            @endif
        </div>

    </div>

    <script>
        function toggleCheck() {
            const chk = document.getElementById('chk');
            const input = document.getElementById('remember_me');
            chk.classList.toggle('checked');
            input.checked = chk.classList.contains('checked');
        }

        const form = document.querySelector('form');
        const btn = document.getElementById('btn-submit');
        const txt = document.getElementById('btn-text');

        @if ($errors->any())
            btn.disabled = false;
        @endif

        form.addEventListener('submit', function () {
            txt.innerHTML = '<span class="spinner"></span> Connexion...';
            btn.disabled = true;
        });
    </script>

</x-guest-layout>