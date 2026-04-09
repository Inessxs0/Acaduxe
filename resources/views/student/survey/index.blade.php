<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Personality & Interest Survey') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <!-- Barre de progression -->
                    <div class="mb-6">
                        <div class="flex justify-between text-sm text-gray-500 mb-1">
                            <span>{{ __('Question') }} {{ $index + 1 }} / {{ $totalQuestions }}</span>
                            <span>{{ $progress }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $progress }}%"></div>
                        </div>
                    </div>
                    
                    <!-- Question -->
                    <div class="mb-8">
                        <h3 class="text-xl font-bold mb-6">{{ $question->translated_question }}</h3>
                        
                        <form method="POST" action="{{ route('student.survey.save', ['index' => $index]) }}" id="survey-form">
                            @csrf
                            
                            <div class="space-y-4">
                                <!-- Échelle de Likert 1-5 -->
                                <div class="grid grid-cols-5 gap-2 text-center">
                                    <div class="text-center">
                                        <label class="block">
                                            <input type="radio" name="answer" value="1" 
                                                   {{ $existingAnswer && $existingAnswer->answer_value == 1 ? 'checked' : '' }}
                                                   class="w-8 h-8" required>
                                            <span class="text-xs block mt-1">{{ __('Strongly Disagree') }}</span>
                                        </label>
                                    </div>
                                    <div class="text-center">
                                        <label class="block">
                                            <input type="radio" name="answer" value="2"
                                                   {{ $existingAnswer && $existingAnswer->answer_value == 2 ? 'checked' : '' }}
                                                   class="w-8 h-8">
                                            <span class="text-xs block mt-1">{{ __('Disagree') }}</span>
                                        </label>
                                    </div>
                                    <div class="text-center">
                                        <label class="block">
                                            <input type="radio" name="answer" value="3"
                                                   {{ $existingAnswer && $existingAnswer->answer_value == 3 ? 'checked' : '' }}
                                                   class="w-8 h-8">
                                            <span class="text-xs block mt-1">{{ __('Neutral') }}</span>
                                        </label>
                                    </div>
                                    <div class="text-center">
                                        <label class="block">
                                            <input type="radio" name="answer" value="4"
                                                   {{ $existingAnswer && $existingAnswer->answer_value == 4 ? 'checked' : '' }}
                                                   class="w-8 h-8">
                                            <span class="text-xs block mt-1">{{ __('Agree') }}</span>
                                        </label>
                                    </div>
                                    <div class="text-center">
                                        <label class="block">
                                            <input type="radio" name="answer" value="5"
                                                   {{ $existingAnswer && $existingAnswer->answer_value == 5 ? 'checked' : '' }}
                                                   class="w-8 h-8">
                                            <span class="text-xs block mt-1">{{ __('Strongly Agree') }}</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex justify-between mt-8">
                                @if($index > 0)
                                    <a href="{{ route('student.survey.question', ['index' => $index - 1]) }}" 
                                       class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-md">
                                        ← {{ __('Previous') }}
                                    </a>
                                @else
                                    <div></div>
                                @endif
                                
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-md">
                                    {{ $index == $totalQuestions - 1 ? __('Finish') : __('Next →') }}
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Message de sauvegarde automatique -->
                    <div class="text-center text-sm text-gray-500 mt-4">
                        <p>{{ __('Your answers are automatically saved.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>