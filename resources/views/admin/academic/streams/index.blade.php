<x-admin-layout>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">{{ __('Streams Management') }}</h2>
        <a href="{{ route('admin.academic.streams.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
            ➕ {{ __('Add Stream') }}
        </a>
    </div>
    
    <!-- Filtres -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow mb-6 p-4">
        <form method="GET" class="flex gap-4">
            <select name="grade_id" class="rounded-md border-gray-300">
                <option value="">{{ __('All grades') }}</option>
                @foreach($grades as $grade)
                    <option value="{{ $grade->id }}" {{ request('grade_id') == $grade->id ? 'selected' : '' }}>{{ $grade->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md">{{ __('Filter') }}</button>
            <a href="{{ route('admin.academic.streams') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md">{{ __('Reset') }}</a>
        </form>
    </div>
    
    <!-- Tableau -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead>
                <tr>
                    <th>{{ __('Grade') }}</th><th>{{ __('Code') }}</th><th>{{ __('Name') }}</th><th>{{ __('Status') }}</th><th>{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($streams as $stream)
                <tr>
                    <td>{{ $stream->grade->name ?? '-' }}</td>
                    <td><code>{{ $stream->code }}</code></td>
                    <td>{{ $stream->name }}</td>
                    <td>...</td>
                    <td>
                        <a href="{{ route('admin.academic.stream-subjects', $stream->id) }}" class="text-purple-600">📚 Matières</a>
                        <a href="{{ route('admin.academic.streams.edit', $stream->id) }}" class="text-yellow-600">✏️</a>
                        <form action="{{ route('admin.academic.streams.destroy', $stream->id) }}" method="POST" class="inline">@csrf @method('DELETE')<button class="text-red-600">🗑️</button></form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-admin-layout>