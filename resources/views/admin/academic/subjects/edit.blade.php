<x-admin-layout>
    <div class="mb-6">
        <a href="{{ route('admin.academic.subjects') }}" class="text-blue-600 hover:text-blue-800">← {{ __('Back to subjects') }}</a>
    </div>
    
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="p-6 border-b">
            <h2 class="text-2xl font-bold">{{ __('Edit Subject') }} : {{ $subject->name }}</h2>
        </div>
        
        <div class="p-6">
            <form method="POST" action="{{ route('admin.academic.subjects.update', $subject->id) }}">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <div>
                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium mb-1">{{ __('Name (English)') }} *</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $subject->name) }}" 
                                   class="w-full rounded-md border-gray-300" required>
                        </div>
                        
                        <div class="mb-4">
                            <label for="name_ar" class="block text-sm font-medium mb-1">{{ __('Name (Arabic)') }}</label>
                            <input type="text" name="name_ar" id="name_ar" value="{{ old('name_ar', $subject->name_ar) }}" 
                                   class="w-full rounded-md border-gray-300">
                        </div>
                    </div>
                    
                    <div>
                        <div class="mb-4">
                            <label for="name_fr" class="block text-sm font-medium mb-1">{{ __('Name (French)') }}</label>
                            <input type="text" name="name_fr" id="name_fr" value="{{ old('name_fr', $subject->name_fr) }}" 
                                   class="w-full rounded-md border-gray-300">
                        </div>
                        
                        <div class="mb-4">
                            <label for="code" class="block text-sm font-medium mb-1">{{ __('Code') }} *</label>
                            <input type="text" name="code" id="code" value="{{ old('code', $subject->code) }}" 
                                   class="w-full rounded-md border-gray-300" required>
                        </div>
                        
                        <div class="mb-4">
                            <label for="coefficient" class="block text-sm font-medium mb-1">{{ __('Coefficient') }} *</label>
                            <input type="number" name="coefficient" id="coefficient" value="{{ old('coefficient', $subject->coefficient) }}" 
                                   step="0.5" min="0.5" max="10" class="w-full rounded-md border-gray-300" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="flex items-center">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $subject->is_active) ? 'checked' : '' }}>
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