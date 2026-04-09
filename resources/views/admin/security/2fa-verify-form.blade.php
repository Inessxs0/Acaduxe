<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2FA Verification - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white rounded-lg shadow-lg p-8 max-w-md w-full">
        <div class="text-center mb-6">
            <div class="text-5xl mb-4">🔐</div>
            <h1 class="text-2xl font-bold">{{ __('Two-Factor Authentication') }}</h1>
            <p class="text-gray-600 mt-2">{{ __('Enter the code from your authenticator app') }}</p>
        </div>

        <form method="POST" action="{{ route('admin.security.2fa.verify') }}">
            @csrf
            <div class="mb-6">
                <input type="text" name="code" placeholder="000000" class="w-full rounded-md border-gray-300 text-center text-3xl tracking-wider font-mono py-4" maxlength="6" autofocus required>
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-md font-bold">
                {{ __('Verify') }}
            </button>
        </form>

        <div class="text-center mt-6">
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-sm text-gray-500 hover:text-gray-700">
                {{ __('Logout and try again') }}
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
        </div>
    </div>
</body>
</html>