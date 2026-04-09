<x-admin-layout>
    <style>
        .edit-container {
            max-width: 1200px;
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

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.05); }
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

        /* Question ID Badge */
        .question-id-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(139,92,246,0.15);
            border: 1px solid rgba(139,92,246,0.3);
            border-radius: 40px;
            padding: 4px 12px;
            font-size: 12px;
            font-weight: 500;
            color: #a78bfa;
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
            min-height: 100px;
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

        /* Error message */
        .error-message {
            color: #f87171;
            font-size: 12px;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Grid spacing */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        /* Status Badge */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 14px;
            border-radius: 40px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-active {
            background: rgba(16,185,129,0.15);
            color: #34d399;
            border: 1px solid rgba(16,185,129,0.3);
        }

        .status-inactive {
            background: rgba(239,68,68,0.15);
            color: #f87171;
            border: 1px solid rgba(239,68,68,0.3);
        }

        .pulse-dot {
            width: 6px;
            height: 6px;
            background-color: #10b981;
            border-radius: 50%;
            display: inline-block;
            animation: pulse 1.5s infinite;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }
            .card-body {
                padding: 20px;
            }
        }
    </style>

    <div class="edit-container">
        
        <!-- Back Button -->
        <a href="{{ route('admin.survey.index') }}" class="back-link animate-fadeInUp">
            <i class="fas fa-arrow-left"></i> {{ __('Back to questions') }}
        </a>
        
        <!-- Main Card -->
        <div class="form-card">
            <div class="card-header">
                <div class="flex flex-wrap justify-between items-center gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-yellow-500/20 to-orange-500/20 flex items-center justify-center">
                            <i class="fas fa-edit text-xl text-yellow-400"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-white">{{ __('Edit Question') }}</h2>
                            <p class="text-gray-400 text-sm mt-1">{{ __('Modify the survey question details') }}</p>
                        </div>
                    </div>
                    <div class="question-id-badge">
                        <i class="fas fa-hashtag"></i> ID: {{ $question->id }}
                        <span class="mx-1">•</span>
                        @if($question->is_active)
                            <span class="status-active" style="padding: 2px 8px;">
                                <span class="pulse-dot"></span> {{ __('Active') }}
                            </span>
                        @else
                            <span class="status-inactive" style="padding: 2px 8px;">
                                <i class="fas fa-ban"></i> {{ __('Inactive') }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <form method="POST" action="{{ route('admin.survey.update', $question->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-grid">
                        
                        <!-- Colonne gauche -->
                        <div class="animate-fadeInLeft delay-100">
                            <div class="section-title">
                                <i class="fas fa-language"></i>
                                <span>{{ __('Question Content') }}</span>
                            </div>
                            
                            <!-- Question (Anglais) -->
                            <div class="mb-4">
                                <label for="question" class="form-label">
                                    <i class="fas fa-flag-usa"></i>
                                    <span>{{ __('Question (English)') }}</span>
                                    <span class="required">*</span>
                                </label>
                                <textarea name="question" id="question" rows="3" class="form-textarea" 
                                          placeholder="{{ __('Enter the question in English...') }}" required>{{ old('question', $question->question) }}</textarea>
                                @error('question') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                            </div>
                            
                            <!-- Question (Arabe) -->
                            <div class="mb-4">
                                <label for="question_ar" class="form-label">
                                    <i class="fas fa-flag"></i>
                                    <span>{{ __('Question (Arabic)') }}</span>
                                </label>
                                <textarea name="question_ar" id="question_ar" rows="3" class="form-textarea" 
                                          placeholder="{{ __('Enter the question in Arabic...') }}">{{ old('question_ar', $question->question_ar) }}</textarea>
                                <div class="form-hint">
                                    <i class="fas fa-info-circle"></i>
                                    <span>{{ __('Optional - for Arabic interface') }}</span>
                                </div>
                                @error('question_ar') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                            </div>
                            
                            <!-- Question (Français) -->
                            <div class="mb-4">
                                <label for="question_fr" class="form-label">
                                    <i class="fas fa-flag-fr"></i>
                                    <span>{{ __('Question (French)') }}</span>
                                </label>
                                <textarea name="question_fr" id="question_fr" rows="3" class="form-textarea" 
                                          placeholder="{{ __('Enter the question in French...') }}">{{ old('question_fr', $question->question_fr) }}</textarea>
                                <div class="form-hint">
                                    <i class="fas fa-info-circle"></i>
                                    <span>{{ __('Optional - for French interface') }}</span>
                                </div>
                                @error('question_fr') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                            </div>
                        </div>
                        
                        <!-- Colonne droite -->
                        <div class="animate-fadeInRight delay-200">
                            <div class="section-title">
                                <i class="fas fa-cog"></i>
                                <span>{{ __('Question Settings') }}</span>
                            </div>
                            
                            <!-- Catégorie -->
                            <div class="mb-4">
                                <label for="category" class="form-label">
                                    <i class="fas fa-tag"></i>
                                    <span>{{ __('Category') }}</span>
                                    <span class="required">*</span>
                                </label>
                                <select name="category" id="category" class="form-select" required>
                                    <option value="personality" {{ old('category', $question->category) == 'personality' ? 'selected' : '' }}>🧠 {{ __('Personality (Big Five)') }}</option>
                                    <option value="interest" {{ old('category', $question->category) == 'interest' ? 'selected' : '' }}>📊 {{ __('Interests (RIASEC)') }}</option>
                                    <option value="cognitive" {{ old('category', $question->category) == 'cognitive' ? 'selected' : '' }}>⚡ {{ __('Cognitive') }}</option>
                                </select>
                                @error('category') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                            </div>
                            
                            <!-- Sous-catégorie -->
                            <div class="mb-4">
                                <label for="subcategory" class="form-label">
                                    <i class="fas fa-layer-group"></i>
                                    <span>{{ __('Subcategory') }}</span>
                                </label>
                                <input type="text" name="subcategory" id="subcategory" value="{{ old('subcategory', $question->subcategory) }}"
                                       class="form-input" placeholder="{{ __('Ex: extraversion, realistic, investigative...') }}">
                                <div class="form-hint">
                                    <i class="fas fa-info-circle"></i>
                                    <span>{{ __('For Big Five or RIASEC types') }}</span>
                                </div>
                                @error('subcategory') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                            </div>
                            
                            <!-- Poids -->
                            <div class="mb-4">
                                <label for="weight" class="form-label">
                                    <i class="fas fa-weight-hanging"></i>
                                    <span>{{ __('Weight') }}</span>
                                    <span class="required">(1-10)</span>
                                </label>
                                <input type="number" name="weight" id="weight" value="{{ old('weight', $question->weight) }}" min="1" max="10"
                                       class="form-input">
                                <div class="form-hint">
                                    <i class="fas fa-chart-line"></i>
                                    <span>{{ __('Higher weight = more important in scoring') }}</span>
                                </div>
                                @error('weight') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                            </div>
                            
                            <!-- Type de question -->
                            <div class="mb-4">
                                <label for="type" class="form-label">
                                    <i class="fas fa-list-ul"></i>
                                    <span>{{ __('Question Type') }}</span>
                                    <span class="required">*</span>
                                </label>
                                <select name="type" id="type" class="form-select" required>
                                    <option value="likert_5" {{ old('type', $question->type) == 'likert_5' ? 'selected' : '' }}>📊 {{ __('Likert Scale (1-5)') }}</option>
                                    <option value="likert_7" {{ old('type', $question->type) == 'likert_7' ? 'selected' : '' }}>📈 {{ __('Likert Scale (1-7)') }}</option>
                                    <option value="multiple_choice" {{ old('type', $question->type) == 'multiple_choice' ? 'selected' : '' }}>☑️ {{ __('Multiple Choice') }}</option>
                                    <option value="text" {{ old('type', $question->type) == 'text' ? 'selected' : '' }}>📝 {{ __('Open Text') }}</option>
                                </select>
                                @error('type') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                            </div>
                            
                            <!-- Actif -->
                            <div class="checkbox-wrapper">
                                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $question->is_active) ? 'checked' : '' }}>
                                <label for="is_active">
                                    <i class="fas fa-toggle-on text-green-400"></i>
                                    {{ __('Active (visible to students)') }}
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="form-divider"></div>
                    <div class="flex justify-end animate-fadeInUp delay-300">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> {{ __('Save Changes') }}
                        </button>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>