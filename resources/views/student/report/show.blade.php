<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 style="font-family:'Syne',sans-serif;font-size:20px;font-weight:700;color:#fff;">
                {{ __('Your Orientation Report') }}
            </h2>
            <div style="font-size:13px;color:rgba(255,255,255,0.4);">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>
    </x-slot>

    <style>
        .report-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 24px;
        }

        /* Animations */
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

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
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

        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-5px);
            }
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

        .animate-scaleIn {
            animation: scaleIn 0.5s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-400 { animation-delay: 0.4s; }
        .delay-500 { animation-delay: 0.5s; }

        /* Report Card */
        .report-card {
            background: rgba(255,255,255,0.04);
            backdrop-filter: blur(10px);
            border: 0.5px solid rgba(255,255,255,0.1);
            border-radius: 32px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        /* Section Styles */
        .section-card {
            background: rgba(255,255,255,0.03);
            border: 0.5px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            padding: 24px;
            margin-bottom: 24px;
            transition: all 0.3s ease;
        }

        .section-card:hover {
            background: rgba(255,255,255,0.05);
            border-color: rgba(255,255,255,0.15);
            transform: translateY(-2px);
        }

        .section-title {
            font-family: 'Syne', sans-serif;
            font-size: 18px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .section-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, rgba(139,92,246,0.2), rgba(59,130,246,0.2));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Badge Styles */
        .strength-badge {
            background: linear-gradient(135deg, rgba(16,185,129,0.15), rgba(5,150,105,0.1));
            border: 0.5px solid rgba(16,185,129,0.3);
            color: #34d399;
            padding: 8px 16px;
            border-radius: 40px;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .strength-badge:hover {
            background: rgba(16,185,129,0.25);
            transform: translateY(-2px);
        }

        .weakness-badge {
            background: linear-gradient(135deg, rgba(245,158,11,0.15), rgba(217,119,6,0.1));
            border: 0.5px solid rgba(245,158,11,0.3);
            color: #fbbf24;
            padding: 8px 16px;
            border-radius: 40px;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .weakness-badge:hover {
            background: rgba(245,158,11,0.25);
            transform: translateY(-2px);
        }

        .career-card {
            background: linear-gradient(135deg, rgba(139,92,246,0.1), rgba(59,130,246,0.05));
            border: 0.5px solid rgba(139,92,246,0.3);
            border-radius: 16px;
            padding: 16px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .career-card:hover {
            background: linear-gradient(135deg, rgba(139,92,246,0.2), rgba(59,130,246,0.1));
            transform: translateX(5px);
            border-color: rgba(139,92,246,0.5);
        }

        /* Progress Bar */
        .progress-bar-container {
            background: rgba(255,255,255,0.1);
            border-radius: 12px;
            overflow: hidden;
        }

        .progress-bar-fill {
            background: linear-gradient(90deg, #8b5cf6, #3b82f6, #8b5cf6);
            background-size: 200% 100%;
            transition: width 0.8s ease;
            height: 8px;
            border-radius: 12px;
        }

        /* AI Analysis Box */
        .ai-box {
            background: linear-gradient(135deg, rgba(59,130,246,0.1), rgba(139,92,246,0.05));
            border: 0.5px solid rgba(59,130,246,0.3);
            border-radius: 20px;
            padding: 24px;
            position: relative;
            overflow: hidden;
        }

        .ai-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6, #ec4899);
        }

        /* Roadmap Steps */
        .roadmap-step {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            transition: all 0.2s ease;
        }

        .roadmap-step:hover {
            transform: translateX(5px);
        }

        .step-number {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #8b5cf6, #3b82f6);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: bold;
            color: white;
        }

        /* Buttons */
        .btn-dashboard {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 40px;
            padding: 12px 28px;
            font-size: 14px;
            font-weight: 500;
            color: rgba(255,255,255,0.8);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-dashboard:hover {
            background: rgba(255,255,255,0.12);
            color: white;
            transform: translateY(-2px);
        }

        .btn-pdf {
            background: linear-gradient(135deg, #8b5cf6, #6d28d9);
            border: none;
            border-radius: 40px;
            padding: 12px 28px;
            font-size: 14px;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-pdf:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(139, 92, 246, 0.4);
        }

        /* Header decoration */
        .report-header {
            text-align: center;
            margin-bottom: 32px;
            position: relative;
        }

        .report-header h3 {
            font-family: 'Syne', sans-serif;
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #fff, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Floating animation for icons */
        .float-icon {
            animation: float 3s ease-in-out infinite;
        }

        @media print {
            .report-container {
                padding: 0;
                margin: 0;
            }
            .btn-dashboard, .btn-pdf, .no-print {
                display: none;
            }
            .report-card {
                background: white;
                color: black;
            }
            .section-card {
                background: #f9fafb;
                border: 1px solid #e5e7eb;
            }
            .section-title {
                color: #1f2937;
            }
            .strength-badge, .weakness-badge {
                background: #f3f4f6;
                color: #1f2937;
                border: 1px solid #d1d5db;
            }
        }
    </style>

    <div class="report-container">
        
        @php
            $strengths = is_array($report->strengths) ? $report->strengths : (json_decode($report->strengths, true) ?? []);
            $weaknesses = is_array($report->weaknesses) ? $report->weaknesses : (json_decode($report->weaknesses, true) ?? []);
            $personalityProfile = is_array($report->personality_profile) ? $report->personality_profile : (json_decode($report->personality_profile, true) ?? []);
            $recommendedCareers = is_array($report->recommended_careers) ? $report->recommended_careers : (json_decode($report->recommended_careers, true) ?? []);
            $recommendedPaths = is_array($report->recommended_paths) ? $report->recommended_paths : (json_decode($report->recommended_paths, true) ?? []);
            $improvementRoadmap = is_array($report->improvement_roadmap) ? $report->improvement_roadmap : (json_decode($report->improvement_roadmap, true) ?? []);
        @endphp
        
        <!-- Report Card -->
        <div class="report-card animate-fadeInUp">
            <div class="p-8">
                
                <!-- Header -->
                <div class="report-header animate-scaleIn">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-purple-500/20 to-blue-500/20 mb-4 float-icon">
                        <svg class="w-8 h-8 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3>{{ $report->title }}</h3>
                    <div class="flex items-center justify-center gap-2 mt-3">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="text-gray-400 text-sm">{{ __('Generated on') }}: {{ $report->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
                
                <!-- AI Analysis -->
                <div class="section-card animate-fadeInLeft delay-100">
                    <div class="section-title">
                        <div class="section-icon">
                            <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                            </svg>
                        </div>
                        <h4>{{ __('AI Analysis') }}</h4>
                    </div>
                    <div class="ai-box">
                        <p class="text-gray-300 leading-relaxed whitespace-pre-line">{{ $report->ai_explanation }}</p>
                    </div>
                </div>
                
                <!-- Strengths & Weaknesses -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Strengths -->
                    <div class="section-card animate-fadeInLeft delay-200">
                        <div class="section-title">
                            <div class="section-icon">
                                <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"/>
                                </svg>
                            </div>
                            <h4>{{ __('Your Strengths') }} 💪</h4>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @forelse($strengths as $strength)
                                <span class="strength-badge">{{ $strength }}</span>
                            @empty
                                <p class="text-gray-500 text-sm">{{ __('No strengths data available.') }}</p>
                            @endforelse
                        </div>
                    </div>
                    
                    <!-- Weaknesses -->
                    <div class="section-card animate-fadeInRight delay-200">
                        <div class="section-title">
                            <div class="section-icon">
                                <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <h4>{{ __('Areas for Improvement') }} 📈</h4>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @forelse($weaknesses as $weakness)
                                <span class="weakness-badge">{{ $weakness }}</span>
                            @empty
                                <p class="text-gray-500 text-sm">{{ __('No weaknesses data available.') }}</p>
                            @endforelse
                        </div>
                    </div>
                </div>
                
                <!-- Personality Profile -->
                @if(count($personalityProfile) > 0)
                <div class="section-card animate-fadeInUp delay-300">
                    <div class="section-title">
                        <div class="section-icon">
                            <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                        <h4>{{ __('Personality Profile') }} 🧠</h4>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($personalityProfile as $trait => $score)
                            <div class="bg-white/5 rounded-xl p-4 transition-all hover:bg-white/10">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="font-medium text-white">{{ ucfirst($trait) }}</span>
                                    <span class="text-sm font-semibold" style="color: {{ $score >= 4 ? '#34d399' : ($score >= 3 ? '#fbbf24' : '#f87171') }}">
                                        {{ $score }}/5
                                    </span>
                                </div>
                                <div class="progress-bar-container">
                                    <div class="progress-bar-fill" style="width: {{ ($score / 5) * 100 }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
                
                <!-- Recommended Careers -->
                @if(count($recommendedCareers) > 0)
                <div class="section-card animate-fadeInLeft delay-400">
                    <div class="section-title">
                        <div class="section-icon">
                            <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <h4>{{ __('Recommended Careers') }} 🎯</h4>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($recommendedCareers as $career)
                            <div class="career-card">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-purple-500/20 flex items-center justify-center">
                                        <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                        </svg>
                                    </div>
                                    <span class="font-medium text-white">{{ $career }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
                
                <!-- Recommended Academic Paths -->
                @if(count($recommendedPaths) > 0)
                <div class="section-card animate-fadeInRight delay-400">
                    <div class="section-title">
                        <div class="section-icon">
                            <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <h4>{{ __('Recommended Academic Paths') }} 🎓</h4>
                    </div>
                    <div class="space-y-2">
                        @foreach($recommendedPaths as $path)
                            <div class="bg-gradient-to-r from-blue-500/10 to-purple-500/5 rounded-xl p-3 transition-all hover:from-blue-500/20">
                                <div class="flex items-center gap-3">
                                    <span class="text-blue-400">→</span>
                                    <span class="text-gray-300">{{ $path }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
                
                <!-- Improvement Roadmap -->
                @if(count($improvementRoadmap) > 0)
                <div class="section-card animate-fadeInUp delay-500">
                    <div class="section-title">
                        <div class="section-icon">
                            <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                            </svg>
                        </div>
                        <h4>{{ __('Improvement Roadmap') }} 🗺️</h4>
                    </div>
                    <div class="space-y-1">
                        @foreach($improvementRoadmap as $index => $step)
                            <div class="roadmap-step">
                                <div class="step-number">{{ $index + 1 }}</div>
                                <span class="text-gray-300">{{ $step }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
                
                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center mt-8 pt-6 border-t border-white/10 animate-fadeInUp no-print">
                    <a href="{{ route('student.dashboard') }}" class="btn-dashboard">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        {{ __('Back to Dashboard') }}
                    </a>
                    <button onclick="window.print()" class="btn-pdf">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        {{ __('Print / Save as PDF') }}
                    </button>
                </div>
                
            </div>
        </div>
    </div>
</x-app-layout>