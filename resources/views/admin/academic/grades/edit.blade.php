<x-admin-layout>
    <style>
        .edit-container {
            max-width: 800px;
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

        /* Grade ID Badge */
        .grade-id-badge {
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
        .form-input {
            width: 100%;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 12px 16px;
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

        .pulse-dot {
            width: 6px;
            height: 6px;
            background-color: #10b981;
            border-radius: 50%;
            display: inline-block;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.2); }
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
        <a href="{{ route('admin.academic.grades') }}" class="back-link animate-fadeInUp">
            <i class="fas fa-arrow-left"></i> {{ __('Back to grades') }}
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
                            <h2 class="text-2xl font-bold text-white">{{ __('Edit Grade Level') }}</h2>
                            <p class="text-gray-400 text-sm mt-1">{{ __('Modify the grade level details') }}</p>
                        </div>
                    </div>
                    <div class="grade-id-badge">
                        <i class="fas fa-hashtag"></i> ID: {{ $grade->id }}
                        <span class="mx-1">•</span>
                        <span class="status-active" style="padding: 2px 8px;">
                            <span class="pulse-dot"></span> {{ $grade->is_active ? __('Active') : __('Inactive') }}
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <form method="POST" action="{{ route('admin.academic.grades.update', $grade->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-grid">
                        
                        <!-- Colonne gauche -->
                        <div class="animate-fadeInLeft delay-100">
                            <div class="section-title">
                                <i class="fas fa-language"></i>
                                <span>{{ __('Names') }}</span>
                            </div>
                            
                            <!-- Nom (Anglais) -->
                            <div class="mb-4">
                                <label for="name" class="form-label">
                                    <i class="fas fa-flag-usa"></i>
                                    <span>{{ __('Name (English)') }}</span>
                                    <span class="required">*</span>
                                </label>
                                <input type="text" name="name" id="name" value="{{ old('name', $grade->name) }}" 
                                       class="form-input" placeholder="{{ __('Enter grade name in English') }}" required>
                                @error('name') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                            </div>
                            
                            <!-- Nom (Arabe) -->
                            <div class="mb-4">
                                <label for="name_ar" class="form-label">
                                    <i class="fas fa-flag"></i>
                                    <span>{{ __('Name (Arabic)') }}</span>
                                </label>
                                <input type="text" name="name_ar" id="name_ar" value="{{ old('name_ar', $grade->name_ar) }}" 
                                       class="form-input" placeholder="{{ __('Enter grade name in Arabic') }}">
                                <div class="form-hint">
                                    <i class="fas fa-info-circle"></i>
                                    <span>{{ __('Optional - for Arabic interface') }}</span>
                                </div>
                                @error('name_ar') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                            </div>
                        </div>
                        
                        <!-- Colonne droite -->
                        <div class="animate-fadeInRight delay-200">
                            <div class="section-title">
                                <i class="fas fa-cog"></i>
                                <span>{{ __('Settings') }}</span>
                            </div>
                            
                            <!-- Nom (Français) -->
                            <div class="mb-4">
                                <label for="name_fr" class="form-label">
                                    <i class="fas fa-flag-fr"></i>
                                    <span>{{ __('Name (French)') }}</span>
                                </label>
                                <input type="text" name="name_fr" id="name_fr" value="{{ old('name_fr', $grade->name_fr) }}" 
                                       class="form-input" placeholder="{{ __('Enter grade name in French') }}">
                                <div class="form-hint">
                                    <i class="fas fa-info-circle"></i>
                                    <span>{{ __('Optional - for French interface') }}</span>
                                </div>
                                @error('name_fr') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                            </div>
                            
                            <!-- Ordre -->
                            <div class="mb-4">
                                <label for="order" class="form-label">
                                    <i class="fas fa-sort-numeric-down"></i>
                                    <span>{{ __('Order') }}</span>
                                    <span class="required">*</span>
                                </label>
                                <input type="number" name="order" id="order" value="{{ old('order', $grade->order) }}" 
                                       class="form-input" placeholder="{{ __('1, 2, 3...') }}" required>
                                <div class="form-hint">
                                    <i class="fas fa-info-circle"></i>
                                    <span>{{ __('Determines the display order (1, 2, 3...)') }}</span>
                                </div>
                                @error('order') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                            </div>
                            
                            <!-- Actif -->
                            <div class="checkbox-wrapper">
                                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $grade->is_active) ? 'checked' : '' }}>
                                <label for="is_active">
                                    <i class="fas fa-toggle-on text-green-400"></i>
                                    {{ __('Active') }}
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