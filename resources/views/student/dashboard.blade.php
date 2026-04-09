<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 style="font-family:'Syne',sans-serif;font-size:20px;font-weight:700;color:#fff;">
                {{ __('Student Dashboard') }}
            </h2>
            <div style="font-size:13px;color:rgba(255,255,255,0.4);">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>
    </x-slot>

    <style>
        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 24px;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes shimmer {
            0% {
                background-position: -1000px 0;
            }
            100% {
                background-position: 1000px 0;
            }
        }

        @keyframes softPulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.6; }
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.6s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .animate-fadeInLeft {
            animation: fadeInLeft 0.5s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .animate-fadeInRight {
            animation: fadeInRight 0.5s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .step-card {
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .step-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.3);
        }

        .welcome-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow: hidden;
        }

        .welcome-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: shimmer 8s infinite;
        }

        .progress-bar-container {
            background: rgba(255,255,255,0.2);
            border-radius: 12px;
            overflow: hidden;
        }

        .progress-bar-fill {
            background: linear-gradient(90deg, #10b981, #34d399, #10b981);
            background-size: 200% 100%;
            transition: width 0.5s ease;
        }

        .stat-card {
            background: rgba(255,255,255,0.03);
            backdrop-filter: blur(10px);
            border: 0.5px solid rgba(255,255,255,0.1);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            background: rgba(255,255,255,0.06);
            border-color: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }

        .btn-generate {
            background: linear-gradient(135deg, #8b5cf6, #6d28d9);
            transition: all 0.3s ease;
        }

        .btn-generate:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(139, 92, 246, 0.4);
        }

        .pending-badge {
            animation: softPulse 2s infinite;
        }

        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-400 { animation-delay: 0.4s; }
    </style>

    <div class="dashboard-container">
        
        @php
            // Calcul des variables de progression
            $completedSteps = 0;
            if($stats['has_profile']) $completedSteps++;
            if($stats['has_academic_info']) $completedSteps++;
            if($stats['has_grades']) $completedSteps++;
            if($stats['has_survey']) $completedSteps++;
            $progress = ($completedSteps / 4) * 100;
        @endphp

        <!-- Welcome Card -->
        <div class="welcome-card rounded-2xl shadow-xl mb-8 animate-fadeInUp overflow-hidden">
            <div class="p-8 text-white relative z-10">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                    <div>
                        <h3 class="text-2xl md:text-3xl font-bold mb-2" style="font-family:'Syne',sans-serif;">
                            {{ __('Welcome back') }}, {{ $profile->full_name ?? $user->name }}! 👋
                        </h3>
                        <p class="text-purple-100 text-base">
                            {{ __('Track your progress and get personalized career guidance.') }}
                        </p>
                    </div>
                    @if($stats['has_report'])
                        <div class="mt-4 md:mt-0">
                            <div class="bg-white/20 backdrop-blur rounded-full px-4 py-2 text-sm">
                                🎉 {{ __('Report Ready') }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Stats Overview -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="stat-card rounded-xl p-4 animate-fadeInLeft delay-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-xs uppercase tracking-wide">{{ __('Completed') }}</p>
                        <p class="text-2xl font-bold text-white mt-1">{{ $completedSteps }}/4</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-green-500/20 flex items-center justify-center">
                        <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="stat-card rounded-xl p-4 animate-fadeInLeft delay-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-xs uppercase tracking-wide">{{ __('Average Score') }}</p>
                        <p class="text-2xl font-bold text-white mt-1">{{ $averageScore > 0 ? $averageScore : '—' }}/20</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-purple-500/20 flex items-center justify-center">
                        <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="stat-card rounded-xl p-4 animate-fadeInRight delay-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-xs uppercase tracking-wide">{{ __('Subjects') }}</p>
                        <p class="text-2xl font-bold text-white mt-1">{{ $stats['subjects_count'] ?? 0 }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-blue-500/20 flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="stat-card rounded-xl p-4 animate-fadeInRight delay-400">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-xs uppercase tracking-wide">{{ __('Progress') }}</p>
                        <p class="text-2xl font-bold text-white mt-1">{{ round($progress) }}%</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-orange-500/20 flex items-center justify-center">
                        <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Global Progress Bar -->
        <div class="stat-card rounded-xl p-6 mb-8 animate-fadeInUp">
            <div class="flex justify-between items-center mb-3">
                <h4 class="font-bold text-white" style="font-family:'Syne',sans-serif;">{{ __('Your Progress') }}</h4>
                <span class="text-sm text-gray-400">{{ $completedSteps }}/4 {{ __('steps') }}</span>
            </div>
            <div class="progress-bar-container">
                <div class="progress-bar-fill h-3 rounded-full" style="width: {{ $progress }}%"></div>
            </div>
            <div class="flex justify-between mt-3 text-xs text-gray-400">
                <span>📝 {{ __('Profile') }}</span>
                <span>📚 {{ __('Academic') }}</span>
                <span>📊 {{ __('Grades') }}</span>
                <span>🎯 {{ __('Survey') }}</span>
            </div>
        </div>

        <!-- Steps Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            
            <!-- Step 1 -->
            <div class="step-card bg-white/5 backdrop-blur border border-white/10 rounded-2xl overflow-hidden animate-fadeInLeft delay-100 hover:border-purple-500/30">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-lg">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        @if($stats['has_profile'])
                            <span class="bg-green-500/20 text-green-400 text-xs px-3 py-1 rounded-full">✓ {{ __('Completed') }}</span>
                        @else
                            <span class="bg-yellow-500/20 text-yellow-400 text-xs px-3 py-1 rounded-full pending-badge">⏳ {{ __('Pending') }}</span>
                        @endif
                    </div>
                    <h4 class="text-lg font-bold text-white mb-2" style="font-family:'Syne',sans-serif;">{{ __('Personal Info') }}</h4>
                    <p class="text-sm text-gray-400 mb-4">{{ __('Your name, gender, school type, and contact information.') }}</p>
                    <a href="{{ route('student.wizard.step1') }}" class="inline-flex items-center text-purple-400 hover:text-purple-300 text-sm font-medium transition-colors">
                        {{ $stats['has_profile'] ? __('Edit Information') : __('Get Started') }}
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="step-card bg-white/5 backdrop-blur border border-white/10 rounded-2xl overflow-hidden animate-fadeInLeft delay-200 hover:border-purple-500/30">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-green-500 to-green-600 flex items-center justify-center shadow-lg">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        @if($stats['has_academic_info'])
                            <span class="bg-green-500/20 text-green-400 text-xs px-3 py-1 rounded-full">✓ {{ __('Completed') }}</span>
                        @else
                            <span class="bg-yellow-500/20 text-yellow-400 text-xs px-3 py-1 rounded-full pending-badge">⏳ {{ __('Pending') }}</span>
                        @endif
                    </div>
                    <h4 class="text-lg font-bold text-white mb-2" style="font-family:'Syne',sans-serif;">{{ __('Academic Info') }}</h4>
                    <p class="text-sm text-gray-400 mb-4">{{ __('Your grade level, stream, and subjects.') }}</p>
                    @if($stats['has_academic_info'])
                        <div class="text-sm text-gray-300 mb-3">
                            <span class="text-purple-400">{{ $gradeLevel ?? '-' }}</span> - {{ $stream ?? '-' }}
                        </div>
                    @endif
                    <a href="{{ route('student.wizard.step2') }}" class="inline-flex items-center text-purple-400 hover:text-purple-300 text-sm font-medium transition-colors">
                        {{ $stats['has_academic_info'] ? __('Edit Information') : __('Get Started') }}
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="step-card bg-white/5 backdrop-blur border border-white/10 rounded-2xl overflow-hidden animate-fadeInRight delay-300 hover:border-purple-500/30">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center shadow-lg">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </div>
                        @if($stats['has_grades'])
                            <span class="bg-green-500/20 text-green-400 text-xs px-3 py-1 rounded-full">✓ {{ __('Completed') }}</span>
                        @else
                            <span class="bg-yellow-500/20 text-yellow-400 text-xs px-3 py-1 rounded-full pending-badge">⏳ {{ __('Pending') }}</span>
                        @endif
                    </div>
                    <h4 class="text-lg font-bold text-white mb-2" style="font-family:'Syne',sans-serif;">{{ __('Grades') }}</h4>
                    <p class="text-sm text-gray-400 mb-4">{{ __('Your grades for each subject.') }}</p>
                    @if($stats['has_grades'])
                        <div class="text-sm text-gray-300 mb-3">
                            <span class="text-purple-400">{{ $stats['subjects_count'] ?? 0 }} {{ __('subjects') }}</span>
                            @if($averageScore > 0)
                                <span class="ml-2">| {{ __('Average') }}: {{ $averageScore }}/20</span>
                            @endif
                        </div>
                    @endif
                    <a href="{{ route('student.wizard.step3') }}" class="inline-flex items-center text-purple-400 hover:text-purple-300 text-sm font-medium transition-colors">
                        {{ $stats['has_grades'] ? __('Edit Grades') : __('Get Started') }}
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="step-card bg-white/5 backdrop-blur border border-white/10 rounded-2xl overflow-hidden animate-fadeInRight delay-400 hover:border-purple-500/30">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-orange-500 to-orange-600 flex items-center justify-center shadow-lg">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        @if($stats['has_survey'])
                            <span class="bg-green-500/20 text-green-400 text-xs px-3 py-1 rounded-full">✓ {{ __('Completed') }}</span>
                        @else
                            <span class="bg-yellow-500/20 text-yellow-400 text-xs px-3 py-1 rounded-full pending-badge">⏳ {{ __('Pending') }}</span>
                        @endif
                    </div>
                    <h4 class="text-lg font-bold text-white mb-2" style="font-family:'Syne',sans-serif;">{{ __('Personality Survey') }}</h4>
                    <p class="text-sm text-gray-400 mb-4">{{ __('Discover your personality type and career interests.') }}</p>
                    @if($stats['has_grades'])
                        <a href="{{ route('student.survey.start') }}" class="inline-flex items-center text-purple-400 hover:text-purple-300 text-sm font-medium transition-colors">
                            {{ $stats['has_survey'] ? __('Retake Survey') : __('Get Started') }}
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    @else
                        <button disabled class="text-gray-500 text-sm font-medium cursor-not-allowed">
                            🔒 {{ __('Complete grades first') }}
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Generate Report Section -->
        @if($stats['has_survey'] && !$stats['has_report'])
        <div class="animate-fadeInUp">
            <div class="bg-gradient-to-r from-purple-600/20 to-pink-600/20 backdrop-blur border border-purple-500/30 rounded-2xl p-8 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-purple-500/20 mb-4">
                    <svg class="w-8 h-8 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h4 class="text-xl font-bold text-white mb-3" style="font-family:'Syne',sans-serif;">{{ __('Ready to Generate Your Report!') }}</h4>
                <p class="text-gray-400 mb-6 max-w-md mx-auto">
                    {{ __('All steps are complete! Click the button below to generate your personalized career orientation report.') }}
                </p>
                <a href="{{ route('student.report.generate') }}" class="btn-generate inline-flex items-center px-6 py-3 rounded-xl text-white font-semibold transition-all">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    {{ __('Generate My Report') }}
                </a>
            </div>
        </div>
        @endif

        <!-- Latest Report Section -->
        @if($stats['has_report'])
        <div class="animate-fadeInUp">
            <div class="stat-card rounded-2xl p-6">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-green-500/20 flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <h4 class="text-lg font-bold text-white" style="font-family:'Syne',sans-serif;">{{ __('Your Latest Report') }}</h4>
                    </div>
                    <a href="#" class="text-purple-400 hover:text-purple-300 text-sm font-medium transition-colors inline-flex items-center mt-3 md:mt-0">
                        {{ __('View Details') }}
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
                <div class="border-t border-white/10 pt-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <p class="text-gray-400 text-xs uppercase tracking-wide">{{ __('Generated on') }}</p>
                            <p class="text-white font-medium mt-1">{{ $latestReport->created_at->format('d/m/Y') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs uppercase tracking-wide">{{ __('Status') }}</p>
                            <p class="text-green-400 font-medium mt-1 flex items-center">
                                <span class="w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></span>
                                {{ __('Ready') }}
                            </p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs uppercase tracking-wide">{{ __('Recommendations') }}</p>
                            <p class="text-white font-medium mt-1">{{ $latestReport->recommendations_count ?? 0 }} {{ __('careers') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

    </div>
</x-app-layout>