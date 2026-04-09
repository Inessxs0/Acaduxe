<x-admin-layout>
    <div class="mb-6">
        <a href="{{ route('admin.academic.streams') }}" class="text-blue-600 hover:text-blue-800">← {{ __('Back to streams') }}</a>
    </div>
    
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="p-6 border-b">
            <h2 class="text-2xl font-bold">{{ __('Edit Stream') }} : {{ $stream->name }}</h2>
        </div>
        
        <div class="p-6">
            <form method="POST" action="{{ route('admin.academic.streams.update', $stream->id) }}">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <div>
                        <div class="mb-4">
                            <label for="grade_id" class="block text-sm font-medium mb-1">{{ __('Grade Level') }} *</label>
                            <select name="grade_id" id="grade_id" class="w-full rounded-md border-gray-300" required>
                                <option value="">{{ __('Select grade') }}</option>
                                @foreach($grades as $grade)
                                    <option value="{{ $grade->id }}" {{ old('grade_id', $stream->grade_id) == $grade->id ? 'selected' : '' }}>
                                        {{ $grade->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('grade_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        
                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium mb-1">{{ __('Name (English)') }} *</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $stream->name) }}" 
                                   class="w-full rounded-md border-gray-300" required>
                        </div>
                        
                        <div class="mb-4">
                            <label for="name_ar" class="block text-sm font-medium mb-1">{{ __('Name (Arabic)') }}</label>
                            <input type="text" name="name_ar" id="name_ar" value="{{ old('name_ar', $stream->name_ar) }}" 
                                   class="w-full rounded-md border-gray-300">
                        </div>
                    </div>
                    
                    <div>
                        <div class="mb-4">
                            <label for="name_fr" class="block text-sm font-medium mb-1">{{ __('Name (French)') }}</label>
                            <input type="text" name="name_fr" id="name_fr" value="{{ old('name_fr', $stream->name_fr) }}" 
                                   class="w-full rounded-md border-gray-300">
                        </div>
                        
                        <div class="mb-4">
                            <label for="code" class="block text-sm font-medium mb-1">{{ __('Code') }} *</label>
                            <input type="text" name="code" id="code" value="{{ old('code', $stream->code) }}" 
                                   class="w-full rounded-md border-gray-300" required>
                            <p class="text-xs text-gray-500 mt-1">{{ __('Unique identifier (ex: 2BAC-SM, TC-SCI)') }}</p>
                        </div>
                        
                        <div class="mb-4">
                            <label class="flex items-center">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $stream->is_active) ? 'checked' : '' }}>
                                <span class="ml-2 text-sm">{{ __('Active') }}</span>
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end mt-6 pt-4 border-t">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-md">
                        {{ __('Save Changes') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>