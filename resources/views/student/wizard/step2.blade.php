<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 style="font-family:'Syne',sans-serif;font-size:20px;font-weight:700;color:#fff;">
                {{ __('Step 2 : Academic Information') }}
            </h2>
            <div style="font-size:13px;color:rgba(255,255,255,0.4);">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>
    </x-slot>

    <style>
        .wizard-container {
            max-width: 720px;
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

        .step-circle.pending {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            color: rgba(255,255,255,0.4);
        }

        .step-label {
            font-size: 12px;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .step-label.completed, .step-label.active {
            color: #a78bfa;
        }

        .step-label.pending {
            color: rgba(255,255,255,0.35);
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

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: rgba(255,255,255,0.7);
            margin-bottom: 8px;
        }

        .form-input {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 12px;
            font-size: 14px;
            color: #fff;
            transition: all 0.2s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: #8b5cf6;
            background: rgba(255,255,255,0.08);
            box-shadow: 0 0 0 3px rgba(139,92,246,0.2);
        }

        .form-input::placeholder {
            color: rgba(255,255,255,0.3);
        }

        .form-hint {
            font-size: 12px;
            color: rgba(255,255,255,0.35);
            margin-top: 6px;
        }

        .error-message {
            color: #f87171;
            font-size: 12px;
            margin-top: 6px;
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

        .btn-next {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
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
        }

        .btn-next:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(59,130,246,0.4);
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
                <div class="step-circle active">2</div>
                <div class="step-label active">{{ __('Academic Info') }}</div>
            </div>
            <div class="step-item">
                <div class="step-circle pending">3</div>
                <div class="step-label pending">{{ __('Grades') }}</div>
            </div>
            <div class="step-item">
                <div class="step-circle pending">4</div>
                <div class="step-label pending">{{ __('Confirmation') }}</div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="form-card">
            <form method="POST" action="{{ route('student.wizard.postStep2') }}">
                @csrf

                <!-- Grade Level (saisie libre) -->
                <div class="mb-5">
                    <label class="form-label">{{ __('Grade Level') }} *</label>
                    <input type="text" 
                           name="grade_level" 
                           value="{{ old('grade_level', session('selected_grade_level')) }}"
                           placeholder="{{ __('Ex: Tronc Commun, 1ère Bac, 2ème Bac, Bac+1...') }}"
                           class="form-input"
                           required>
                    <div class="form-hint">{{ __('Enter your current grade level') }}</div>
                    @error('grade_level') 
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Stream (saisie libre) -->
                <div class="mb-6">
                    <label class="form-label">{{ __('Stream / Specialization') }} *</label>
                    <input type="text" 
                           name="stream" 
                           value="{{ old('stream', session('selected_stream')) }}"
                           placeholder="{{ __('Ex: Sciences Mathématiques, Sciences Expérimentales, Économie, Lettres...') }}"
                           class="form-input"
                           required>
                    <div class="form-hint">{{ __('Enter your stream or specialization') }}</div>
                    @error('stream') 
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="flex justify-between">
                    <a href="{{ route('student.wizard.step1') }}" class="btn-prev">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M19 12H5M12 5l-7 7 7 7"/>
                        </svg>
                        {{ __('Previous') }}
                    </a>
                    <button type="submit" class="btn-next">
                        {{ __('Next Step') }}
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>