<x-admin-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold">{{ __('Notification Providers') }} 🔌</h2>
        <p class="text-gray-600 mt-1">{{ __('Configure email, SMS and push notification providers') }}</p>
    </div>

    <form method="POST" action="{{ route('admin.notifications.providers-update') }}">
        @csrf

        <!-- Email Providers -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow mb-6">
            <div class="p-4 border-b bg-gray-50 dark:bg-gray-700">
                <h3 class="font-bold text-lg">📧 {{ __('Email Providers') }}</h3>
            </div>
            <div class="p-4">
                @php $emailProviders = $providers->where('type', 'email'); @endphp
                @forelse($emailProviders as $provider)
                <div class="border rounded-lg p-4 mb-4">
                    <div class="flex justify-between items-center mb-3">
                        <div>
                            <span class="font-bold">{{ $provider->name }}</span>
                            <span class="text-xs text-gray-500 ml-2">({{ $provider->code }})</span>
                        </div>
                        <label class="flex items-center">
                            <input type="checkbox" name="providers[{{ $provider->id }}][is_active]" value="1" {{ $provider->is_active ? 'checked' : '' }}>
                            <span class="ml-2 text-sm">{{ __('Active') }}</span>
                        </label>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="text-xs text-gray-500">API Key</label>
                            <input type="text" name="providers[{{ $provider->id }}][config][api_key]" value="{{ $provider->getConfig('api_key') }}" class="w-full rounded border-gray-300 text-sm">
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Secret Key</label>
                            <input type="password" name="providers[{{ $provider->id }}][config][secret_key]" value="{{ $provider->getConfig('secret_key') }}" class="w-full rounded border-gray-300 text-sm">
                        </div>
                    </div>
                    <div class="mt-2">
                        <label class="text-xs text-gray-500">From Email</label>
                        <input type="email" name="providers[{{ $provider->id }}][config][from_email]" value="{{ $provider->getConfig('from_email') }}" class="w-full rounded border-gray-300 text-sm">
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">{{ __('No email providers configured') }}</p>
                @endforelse
            </div>
        </div>

        <!-- SMS Providers -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow mb-6">
            <div class="p-4 border-b bg-gray-50 dark:bg-gray-700">
                <h3 class="font-bold text-lg">📱 {{ __('SMS Providers') }}</h3>
            </div>
            <div class="p-4">
                @php $smsProviders = $providers->where('type', 'sms'); @endphp
                @forelse($smsProviders as $provider)
                <div class="border rounded-lg p-4 mb-4">
                    <div class="flex justify-between items-center mb-3">
                        <div>
                            <span class="font-bold">{{ $provider->name }}</span>
                            <span class="text-xs text-gray-500 ml-2">({{ $provider->code }})</span>
                        </div>
                        <label class="flex items-center">
                            <input type="checkbox" name="providers[{{ $provider->id }}][is_active]" value="1" {{ $provider->is_active ? 'checked' : '' }}>
                            <span class="ml-2 text-sm">{{ __('Active') }}</span>
                        </label>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="text-xs text-gray-500">API URL</label>
                            <input type="text" name="providers[{{ $provider->id }}][config][api_url]" value="{{ $provider->getConfig('api_url') }}" class="w-full rounded border-gray-300 text-sm">
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">API Key</label>
                            <input type="text" name="providers[{{ $provider->id }}][config][api_key]" value="{{ $provider->getConfig('api_key') }}" class="w-full rounded border-gray-300 text-sm">
                        </div>
                    </div>
                    <div class="mt-2">
                        <label class="text-xs text-gray-500">Sender Name</label>
                        <input type="text" name="providers[{{ $provider->id }}][config][sender_name]" value="{{ $provider->getConfig('sender_name') }}" class="w-full rounded border-gray-300 text-sm">
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">{{ __('No SMS providers configured') }}</p>
                @endforelse
            </div>
        </div>

        <!-- Push Providers -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow mb-6">
            <div class="p-4 border-b bg-gray-50 dark:bg-gray-700">
                <h3 class="font-bold text-lg">📲 {{ __('Push Notification Providers') }}</h3>
            </div>
            <div class="p-4">
                @php $pushProviders = $providers->where('type', 'push'); @endphp
                @forelse($pushProviders as $provider)
                <div class="border rounded-lg p-4 mb-4">
                    <div class="flex justify-between items-center mb-3">
                        <div>
                            <span class="font-bold">{{ $provider->name }}</span>
                            <span class="text-xs text-gray-500 ml-2">({{ $provider->code }})</span>
                        </div>
                        <label class="flex items-center">
                            <input type="checkbox" name="providers[{{ $provider->id }}][is_active]" value="1" {{ $provider->is_active ? 'checked' : '' }}>
                            <span class="ml-2 text-sm">{{ __('Active') }}</span>
                        </label>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="text-xs text-gray-500">Server Key</label>
                            <input type="text" name="providers[{{ $provider->id }}][config][server_key]" value="{{ $provider->getConfig('server_key') }}" class="w-full rounded border-gray-300 text-sm">
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Sender ID</label>
                            <input type="text" name="providers[{{ $provider->id }}][config][sender_id]" value="{{ $provider->getConfig('sender_id') }}" class="w-full rounded border-gray-300 text-sm">
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">{{ __('No push providers configured') }}</p>
                @endforelse
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-md">
                {{ __('Save All Providers') }}
            </button>
        </div>
    </form>
</x-admin-layout>