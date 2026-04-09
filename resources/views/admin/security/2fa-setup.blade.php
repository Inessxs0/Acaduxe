<x-admin-layout>
    <div class="mb-6">
        <a href="{{ route('admin.security.index') }}" class="text-blue-600 hover:text-blue-800">← {{ __('Back to security') }}</a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 max-w-md mx-auto">
        <h2 class="text-xl font-bold mb-4 text-center">{{ __('Enable Two-Factor Authentication') }} 🔐</h2>

        <div class="text-center mb-6">
            <p class="text-gray-600 mb-4">{{ __('Scan the QR code below with Google Authenticator or any 2FA app.') }}</p>
            <div class="bg-white p-4 inline-block rounded-lg">
                {!! $qrCode !!}
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium mb-1">{{ __('Or enter this code manually') }}</label>
            <code class="block bg-gray-100 p-3 rounded text-center font-mono text-lg tracking-wider">{{ $secret }}</code>
        </div>

        <form method="POST" action="{{ route('admin.security.2fa.verify') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">{{ __('Authentication Code') }}</label>
                <input type="text" name="code" placeholder="000000" class="w-full rounded-md border-gray-300 text-center text-2xl tracking-wider font-mono" maxlength="6" required>
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-md font-bold">
                {{ __('Verify and Enable 2FA') }}
            </button>
        </form>
    </div>
</x-admin-layout>