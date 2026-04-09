<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 style="font-family:'Syne',sans-serif;font-size:20px;font-weight:700;color:#fff;">
                {{ __('Step 4 : Confirmation') }}
            </h2>
            <div style="font-size:13px;color:rgba(255,255,255,0.4);">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>
    </x-slot>

    <style>
        .wizard-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 32px 24px 48px;
        }

        /* Progress Bar Styling */
        .progress-steps {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 48px;
            position: relative;
        }

        .progress-steps::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 10%;
            right: 10%;
            height: 2px;
            background: rgba(255,255,255,0.1);
            z-index: 0;
        }

        .step-item {
            position: relative;
            z-index: 1;
            text-align: center;
            flex: 1;
        }

        .step-circle {
            width: 44px;
            height: 44px;
            margin: 0 auto 10px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 18px;
            transition: all 0.3s ease;
        }

        .step-circle.completed {
            background: linear-gradient(135deg, #10b981, #059669);
            box-shadow: 0 4px 12px rgba(16,185,129,0.3);
            color: white;
        }

        .step-circle.active {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            box-shadow: 0 8px 20px rgba(59,130,246,0.3);
            color: white;
        }

        .step-label {
            font-size: 12px;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .step-label.completed, .step-label.active {
            color: #a78bfa;
        }

        /* Form Card */
        .form-card {
            background: rgba(255,255,255,0.04);
            backdrop-filter: blur(2px);
            border: 0.5px solid rgba(255,255,255,0.1);
            border-radius: 24px;
            padding: 32px;
            animation: fadeInUp 0.5s cubic-bezier(0.22,1,0.36,1);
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

        .section-title {
            font-family: 'Syne', sans-serif;
            font-size: 18px;
            font-weight: 600;
            color: #fff;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Review Cards */
        .review-card {
            background: rgba(255,255,255,0.03);
            border: 0.5px solid rgba(255,255,255,0.08);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
            transition: all 0.2s ease;
            animation: slideIn 0.4s cubic-bezier(0.22,1,0.36,1);
        }

        .review-card:nth-child(1) { animation-delay: 0.05s; }
        .review-card:nth-child(2) { animation-delay: 0.1s; }
        .review-card:nth-child(3) { animation-delay: 0.15s; }

        .review-card:hover {
            background: rgba(255,255,255,0.06);
            border-color: rgba(255,255,255,0.15);
        }

        .review-card-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .review-card-header svg {
            width: 20px;
            height: 20px;
            stroke: #a78bfa;
        }

        .review-card-header h4 {
            font-family: 'Syne', sans-serif;
            font-size: 15px;
            font-weight: 600;
            color: #fff;
        }

        .review-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 12px;
        }

        .review-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            padding: 8px 0;
            border-bottom: 1px dashed rgba(255,255,255,0.05);
        }

        .review-label {
            color: rgba(255,255,255,0.5);
            font-weight: 500;
        }

        .review-value {
            color: #fff;
            font-weight: 500;
        }

        .grade-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .grade-item:last-child {
            border-bottom: none;
        }

        .grade-name {
            font-size: 14px;
            color: rgba(255,255,255,0.7);
        }

        .grade-score {
            font-size: 14px;
            font-weight: 600;
            color: #a78bfa;
        }

        .btn-prev {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 40px;
            padding: 12px 24px;
            font-size: 14px;
            font-weight: 500;
            color: rgba(255,255,255,0.7);
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-prev:hover {
            background: rgba(255,255,255,0.12);
            color: #fff;
        }

        .btn-confirm {
            background: linear-gradient(135deg, #10b981, #059669);
            border: none;
            border-radius: 40px;
            padding: 12px 28px;
            font-size: 14px;
            font-weight: 600;
            color: white;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-confirm:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(16,185,129,0.4);
        }

        /* Empty state */
        .empty-grades {
            text-align: center;
            padding: 20px;
            color: rgba(255,255,255,0.4);
            font-size: 14px;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 640px) {
            .wizard-container {
                padding: 20px 16px;
            }
            .form-card {
                padding: 20px;
            }
            .review-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="wizard-container">

        <!-- Progress Steps -->
        <div class="progress-steps">
            <div class="step-item">
                <div class="step-circle completed">✓</div>
                <div class="step-label completed">{{ __('Personal Info') }}</div>
            </div>
            <div class="step-item">
                <div class="step-circle completed">✓</div>
                <div class="step-label completed">{{ __('Academic Info') }}</div>
            </div>
            <div class="step-item">
                <div class="step-circle completed">✓</div>
                <div class="step-label completed">{{ __('Grades') }}</div>
            </div>
            <div class="step-item">
                <div class="step-circle active">4</div>
                <div class="step-label active">{{ __('Confirmation') }}</div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="form-card">
            <div class="section-title">
                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                {{ __('Review your information') }}
            </div>

            <!-- Personal Information Card -->
            <div class="review-card">
                <div class="review-card-header">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <h4>{{ __('Personal Information') }}</h4>
                </div>
                <div class="review-grid">
                    <div class="review-item">
                        <span class="review-label">{{ __('Full Name') }}</span>
                        <span class="review-value">{{ $profile->full_name ?? '-' }}</span>
                    </div>
                    <div class="review-item">
                        <span class="review-label">{{ __('Gender') }}</span>
                        <span class="review-value">{{ ($profile->gender ?? '') == 'male' ? __('Male') : __('Female') }}</span>
                    </div>
                    <div class="review-item">
                        <span class="review-label">{{ __('School Type') }}</span>
                        <span class="review-value">{{ ($profile->school_type ?? '') == 'public' ? __('Public') : __('Private') }}</span>
                    </div>
                    <div class="review-item">
                        <span class="review-label">{{ __('Phone') }}</span>
                        <span class="review-value">{{ $profile->phone ?? '-' }}</span>
                    </div>
                    <div class="review-item">
                        <span class="review-label">{{ __('City') }}</span>
                        <span class="review-value">{{ $profile->city ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- Academic Information Card -->
            <div class="review-card">
                <div class="review-card-header">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    <h4>{{ __('Academic Information') }}</h4>
                </div>
                <div class="review-grid">
                    <div class="review-item">
                        <span class="review-label">{{ __('Grade Level') }}</span>
                        <span class="review-value">{{ $gradeLevel ?? ($stream->grade->name ?? '-') }}</span>
                    </div>
                    <div class="review-item">
                        <span class="review-label">{{ __('Stream') }}</span>
                        <span class="review-value">{{ $streamName ?? ($stream->name ?? '-') }}</span>
                    </div>
                </div>
            </div>

            <!-- Grades Card -->
            <div class="review-card">
                <div class="review-card-header">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <h4>{{ __('Grades') }}</h4>
                </div>
                @if(isset($subjectsWithGrades) && count($subjectsWithGrades) > 0)
                    <div>
                        @foreach($subjectsWithGrades as $subject)
                            <div class="grade-item">
                                <span class="grade-name">{{ $subject['name'] }}</span>
                                <span class="grade-score">
                                    @if(!is_null($subject['score']) && $subject['score'] !== '')
                                        {{ $subject['score'] }} / 20
                                    @else
                                        <span style="color: rgba(255,255,255,0.3);">{{ __('Not graded') }}</span>
                                    @endif
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-grades">
                        {{ __('No grades entered yet.') }}
                    </div>
                @endif
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-between mt-6 pt-4 border-t border-white/10">
                <a href="{{ route('student.wizard.step3') }}" class="btn-prev">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M19 12H5M12 5l-7 7 7 7"/>
                    </svg>
                    {{ __('Previous') }}
                </a>
                <a href="{{ route('student.wizard.complete') }}" class="btn-confirm">
                    {{ __('Confirm & Continue') }}
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>