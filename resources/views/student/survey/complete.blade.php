<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Survey Complete!') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-center text-gray-900 dark:text-gray-100">
                    
                    <!-- Icône de succès -->
                    <div class="w-20 h-20 bg-green-100 dark:bg-green-900 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    
                    <h3 class="text-2xl font-bold mb-4">{{ __('Thank you for completing the survey!') }}</h3>
                    
                    <p class="text-gray-600 dark:text-gray-400 mb-6">
                        {{ __('Your responses have been recorded. We are now analyzing your profile.') }}
                    </p>
                    
                    <!-- Résumé des scores (optionnel) -->
                    <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 mb-6 text-left">
                        <h4 class="font-bold mb-3">{{ __('Your Profile Summary') }}</h4>
                        
                        @if(isset($scores['personality']))
                            <div class="mb-3">
                                <p class="font-medium text-sm text-gray-600">{{ __('Personality Traits') }}</p>
                                <div class="flex flex-wrap gap-2 mt-1">
                                    @foreach($scores['personality'] as $trait => $data)
                                        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                                            {{ ucfirst($trait) }}: {{ $data['score'] }}/5
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        
                        @if(isset($scores['interest']))
                            <div>
                                <p class="font-medium text-sm text-gray-600">{{ __('Career Interests') }}</p>
                                <div class="flex flex-wrap gap-2 mt-1">
                                    @foreach($scores['interest'] as $interest => $data)
                                        <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                                            {{ ucfirst($interest) }}: {{ $data['score'] }}/5
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    <a href="{{ route('student.dashboard') }}" 
                       class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-md">
                        {{ __('Back to Dashboard') }}
                    </a>
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>