<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Generating Your Report') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-center text-gray-900 dark:text-gray-100">
                    
                    <!-- Animation de chargement -->
                    <div class="w-20 h-20 mx-auto mb-6">
                        <svg class="animate-spin h-10 w-10 text-blue-600 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
                    
                    <h3 class="text-xl font-bold mb-4">{{ __('Please wait while we generate your report...') }}</h3>
                    
                    <p class="text-gray-600 dark:text-gray-400 mb-6">
                        {{ __('Our AI is analyzing your academic profile and personality to create a personalized orientation report.') }}
                        <br>
                        {{ __('This may take a few seconds.') }}
                    </p>
                    
                    <div class="text-sm text-gray-500">
                        <p>{{ __('You will be automatically redirected once the report is ready.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Vérifier le statut toutes les 2 secondes
        let checkCount = 0;
        const maxChecks = 60; // 2 minutes maximum
        
        function checkStatus() {
            fetch('{{ route('student.report.check-status', $report->id) }}')
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'completed') {
                        window.location.href = data.redirect;
                    } else if (checkCount >= maxChecks) {
                        window.location.reload();
                    } else {
                        checkCount++;
                        setTimeout(checkStatus, 2000);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    setTimeout(checkStatus, 2000);
                });
        }
        
        setTimeout(checkStatus, 2000);
    </script>
</x-app-layout>