<x-admin-layout>
    <style>
        .create-container {
            max-width: 1100px;
            margin: 0 auto;
        }

        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .animate-fadeInUp { animation: fadeInUp 0.5s ease-out forwards; }
        .animate-fadeInLeft { animation: fadeInLeft 0.4s ease-out forwards; }
        .animate-fadeInRight { animation: fadeInRight 0.4s ease-out forwards; }

        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }

        /* Back Button */
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 40px;
            padding: 8px 20px;
            font-size: 13px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: all 0.2s ease;
            margin-bottom: 24px;
        }

        .back-link:hover {
            background: rgba(255,255,255,0.1);
            color: #fff;
            transform: translateX(-3px);
        }

        /* Main Card */
        .form-card {
            background: rgba(15, 25, 45, 0.5);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            overflow: hidden;
            animation: fadeInUp 0.5s ease-out;
        }

        .card-header {
            padding: 20px 28px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            background: rgba(20, 30, 50, 0.4);
        }

        .card-body {
            padding: 28px;
        }

        /* Section Title */
        .section-title {
            font-size: 14px;
            font-weight: 600;
            color: rgba(255,255,255,0.7);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title i {
            color: #a78bfa;
        }

        /* Form Labels */
        .form-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 600;
            color: rgba(255,255,255,0.7);
            margin-bottom: 8px;
        }

        .form-label i {
            color: #a78bfa;
            font-size: 14px;
        }

        .required {
            color: #ef4444;
            font-size: 12px;
        }

        /* Form Inputs */
        .form-input, .form-textarea, .form-select {
            width: 100%;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            color: #fff;
            transition: all 0.2s ease;
        }

        .form-input:focus, .form-textarea:focus, .form-select:focus {
            outline: none;
            border-color: #8b5cf6;
            background: rgba(255,255,255,0.08);
            box-shadow: 0 0 0 3px rgba(139,92,246,0.2);
        }

        .form-textarea {
            resize: vertical;
            min-height: 120px;
        }

        .form-input::placeholder, .form-textarea::placeholder {
            color: rgba(255,255,255,0.3);
        }

        .form-select option {
            background: #1a1a2e;
            color: #fff;
        }

        /* Hint Text */
        .form-hint {
            font-size: 11px;
            color: rgba(255,255,255,0.35);
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .form-hint i {
            font-size: 10px;
        }

        /* Checkbox */
        .checkbox-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 16px;
            padding: 12px;
            background: rgba(255,255,255,0.03);
            border-radius: 12px;
        }

        .checkbox-wrapper input {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #8b5cf6;
        }

        .checkbox-wrapper label {
            font-size: 13px;
            color: rgba(255,255,255,0.7);
            cursor: pointer;
        }

        /* Submit Button */
        .btn-submit {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            border: none;
            border-radius: 12px;
            padding: 12px 28px;
            font-size: 14px;
            font-weight: 600;
            color: white;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(59,130,246,0.4);
        }

        /* Divider */
        .form-divider {
            margin: 24px 0;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        /* Type Badge Preview */
        .type-preview {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 40px;
            font-size: 11px;
            font-weight: 500;
            margin-top: 8px;
        }

        .preview-email {
            background: rgba(59,130,246,0.15);
            color: #60a5fa;
            border: 1px solid rgba(59,130,246,0.3);
        }

        .preview-sms {
            background: rgba(16,185,129,0.15);
            color: #34d399;
            border: 1px solid rgba(16,185,129,0.3);
        }

        .preview-push {
            background: rgba(139,92,246,0.15);
            color: #a78bfa;
            border: 1px solid rgba(139,92,246,0.3);
        }

        /* Variables Help */
        .variables-help {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 12px;
        }

        .variable-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(139,92,246,0.15);
            border: 1px solid rgba(139,92,246,0.3);
            border-radius: 40px;
            padding: 4px 12px;
            font-size: 11px;
            font-family: monospace;
            color: #a78bfa;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .variable-badge:hover {
            background: rgba(139,92,246,0.25);
            transform: scale(1.02);
        }

        @media (max-width: 768px) {
            .card-body {
                padding: 20px;
            }
        }
    </style>

    <div class="create-container">
        
        <!-- Back Button -->
        <a href="{{ route('admin.notifications.templates') }}" class="back-link animate-fadeInUp">
            <i class="fas fa-arrow-left"></i> {{ __('Back to templates') }}
        </a>
        
        <!-- Main Card -->
        <div class="form-card">
            <div class="card-header">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-green-500/20 to-emerald-500/20 flex items-center justify-center">
                        <i class="fas fa-file-alt text-xl text-green-400"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">{{ __('Create Notification Template') }}</h2>
                        <p class="text-gray-400 text-sm mt-1">{{ __('Create reusable templates for your notifications') }}</p>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <form method="POST" action="{{ route('admin.notifications.templates-store') }}">
                    @csrf
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        
                        <!-- Colonne gauche -->
                        <div class="animate-fadeInLeft delay-100">
                            <div class="section-title">
                                <i class="fas fa-info-circle"></i>
                                <span>{{ __('Template Information') }}</span>
                            </div>
                            
                            <!-- Template Name -->
                            <div class="mb-4">
                                <label for="name" class="form-label">
                                    <i class="fas fa-tag"></i>
                                    <span>{{ __('Template Name') }}</span>
                                    <span class="required">*</span>
                                </label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" 
                                       class="form-input" placeholder="{{ __('welcome_email, payment_confirmation') }}" required>
                                <div class="form-hint">
                                    <i class="fas fa-info-circle"></i>
                                    <span>{{ __('Unique identifier for this template') }}</span>
                                </div>
                                @error('name') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                            </div>
                            
                            <!-- Type -->
                            <div class="mb-4">
                                <label for="type" class="form-label">
                                    <i class="fas fa-tag"></i>
                                    <span>{{ __('Notification Type') }}</span>
                                    <span class="required">*</span>
                                </label>
                                <select name="type" id="type" class="form-select" required>
                                    <option value="email" {{ old('type') == 'email' ? 'selected' : '' }}>
                                        <i class="fas fa-envelope"></i> {{ __('Email') }}
                                    </option>
                                    <option value="sms" {{ old('type') == 'sms' ? 'selected' : '' }}>
                                        <i class="fas fa-sms"></i> {{ __('SMS') }}
                                    </option>
                                    <option value="push" {{ old('type') == 'push' ? 'selected' : '' }}>
                                        <i class="fas fa-bell"></i> {{ __('Push Notification') }}
                                    </option>
                                </select>
                                
                                <!-- Type Preview -->
                                <div id="typePreview" class="type-preview 
                                    {{ old('type', 'email') == 'email' ? 'preview-email' : '' }}
                                    {{ old('type') == 'sms' ? 'preview-sms' : '' }}
                                    {{ old('type') == 'push' ? 'preview-push' : '' }}">
                                    <i class="fas 
                                        {{ old('type', 'email') == 'email' ? 'fa-envelope' : '' }}
                                        {{ old('type') == 'sms' ? 'fa-sms' : '' }}
                                        {{ old('type') == 'push' ? 'fa-bell' : '' }}"></i>
                                    {{ ucfirst(old('type', 'email')) }} {{ __('Template') }}
                                </div>
                                
                                @error('type') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                            </div>
                            
                            <!-- Subject -->
                            <div class="mb-4">
                                <label for="subject" class="form-label">
                                    <i class="fas fa-heading"></i>
                                    <span>{{ __('Subject') }}</span>
                                </label>
                                <input type="text" name="subject" id="subject" value="{{ old('subject') }}" 
                                       class="form-input" placeholder="{{ __('Welcome to Acaduxe!') }}">
                                <div class="form-hint">
                                    <i class="fas fa-info-circle"></i>
                                    <span>{{ __('For email notifications only') }}</span>
                                </div>
                                @error('subject') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                            </div>
                            
                            <!-- Options -->
                            <div class="checkbox-wrapper">
                                <input type="checkbox" name="is_default" id="is_default" value="1" {{ old('is_default') ? 'checked' : '' }}>
                                <label for="is_default">
                                    <i class="fas fa-star text-yellow-400"></i>
                                    {{ __('Set as default template') }}
                                </label>
                            </div>
                            
                            <div class="checkbox-wrapper mt-2">
                                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                <label for="is_active">
                                    <i class="fas fa-toggle-on text-green-400"></i>
                                    {{ __('Active (ready to use)') }}
                                </label>
                            </div>
                        </div>
                        
                        <!-- Colonne droite -->
                        <div class="animate-fadeInRight delay-200">
                            <div class="section-title">
                                <i class="fas fa-language"></i>
                                <span>{{ __('Template Content') }}</span>
                            </div>
                            
                            <!-- Content (English) -->
                            <div class="mb-4">
                                <label for="content" class="form-label">
                                    <i class="fas fa-flag-usa"></i>
                                    <span>{{ __('Content (English)') }}</span>
                                    <span class="required">*</span>
                                </label>
                                <textarea name="content" id="content" rows="6" class="form-textarea" 
                                          placeholder="{{ __('Enter your template content in English...') }}" required>{{ old('content') }}</textarea>
                                
                                <!-- Variables Help -->
                                <div class="variables-help">
                                    <span class="variable-badge" onclick="insertVariable('{{'{{'}}name{{'}}'}}')">
                                        <i class="fas fa-code"></i> {{'{{'}}name{{'}}'}}
                                    </span>
                                    <span class="variable-badge" onclick="insertVariable('{{'{{'}}email{{'}}'}}')">
                                        <i class="fas fa-code"></i> {{'{{'}}email{{'}}'}}
                                    </span>
                                    <span class="variable-badge" onclick="insertVariable('{{'{{'}}link{{'}}'}}')">
                                        <i class="fas fa-code"></i> {{'{{'}}link{{'}}'}}
                                    </span>
                                    <span class="variable-badge" onclick="insertVariable('{{'{{'}}date{{'}}'}}')">
                                        <i class="fas fa-code"></i> {{'{{'}}date{{'}}'}}
                                    </span>
                                </div>
                                
                                <div class="form-hint">
                                    <i class="fas fa-info-circle"></i>
                                    <span>{{ __('Click on variables to insert them into your content') }}</span>
                                </div>
                                @error('content') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                            </div>
                            
                            <!-- Content (Arabic) -->
                            <div class="mb-4">
                                <label for="content_ar" class="form-label">
                                    <i class="fas fa-flag"></i>
                                    <span>{{ __('Content (Arabic)') }}</span>
                                </label>
                                <textarea name="content_ar" id="content_ar" rows="4" class="form-textarea" 
                                          placeholder="{{ __('Enter your template content in Arabic...') }}">{{ old('content_ar') }}</textarea>
                                <div class="form-hint">
                                    <i class="fas fa-info-circle"></i>
                                    <span>{{ __('Optional - for Arabic interface') }}</span>
                                </div>
                                @error('content_ar') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                            </div>
                            
                            <!-- Content (French) -->
                            <div class="mb-4">
                                <label for="content_fr" class="form-label">
                                    <i class="fas fa-flag-fr"></i>
                                    <span>{{ __('Content (French)') }}</span>
                                </label>
                                <textarea name="content_fr" id="content_fr" rows="4" class="form-textarea" 
                                          placeholder="{{ __('Enter your template content in French...') }}">{{ old('content_fr') }}</textarea>
                                <div class="form-hint">
                                    <i class="fas fa-info-circle"></i>
                                    <span>{{ __('Optional - for French interface') }}</span>
                                </div>
                                @error('content_fr') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="form-divider"></div>
                    <div class="flex justify-end animate-fadeInUp delay-300">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> {{ __('Create Template') }}
                        </button>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>

    <script>
        // Update type preview
        const typeSelect = document.getElementById('type');
        const typePreview = document.getElementById('typePreview');
        
        function updateTypePreview() {
            const selectedType = typeSelect.value;
            let icon = '';
            let text = '';
            
            if (selectedType === 'email') {
                icon = 'fa-envelope';
                text = 'Email Template';
                typePreview.className = 'type-preview preview-email';
            } else if (selectedType === 'sms') {
                icon = 'fa-sms';
                text = 'SMS Template';
                typePreview.className = 'type-preview preview-sms';
            } else {
                icon = 'fa-bell';
                text = 'Push Template';
                typePreview.className = 'type-preview preview-push';
            }
            
            typePreview.innerHTML = `<i class="fas ${icon}"></i> ${text}`;
        }
        
        typeSelect.addEventListener('change', updateTypePreview);
        
        // Insert variable into textarea
        function insertVariable(variable) {
            const textarea = document.getElementById('content');
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const text = textarea.value;
            const before = text.substring(0, start);
            const after = text.substring(end);
            
            textarea.value = before + variable + after;
            textarea.focus();
            textarea.setSelectionRange(start + variable.length, start + variable.length);
        }
        
        // Make insertVariable globally available
        window.insertVariable = insertVariable;
    </script>
</x-admin-layout>