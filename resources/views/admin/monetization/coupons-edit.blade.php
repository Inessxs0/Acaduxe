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

        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        .animate-fadeInUp { animation: fadeInUp 0.5s ease-out forwards; }
        .animate-fadeInLeft { animation: fadeInLeft 0.4s ease-out forwards; }
        .animate-fadeInRight { animation: fadeInRight 0.4s ease-out forwards; }
        .animate-scaleIn { animation: scaleIn 0.4s ease-out forwards; }

        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-400 { animation-delay: 0.4s; }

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

        /* Coupon Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 16px;
            padding: 16px;
            transition: all 0.2s ease;
        }

        .stat-card:hover {
            background: rgba(255,255,255,0.05);
            border-color: rgba(139,92,246,0.3);
            transform: translateY(-2px);
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            background: rgba(255,255,255,0.05);
            margin-bottom: 12px;
        }

        .stat-value {
            font-size: 22px;
            font-weight: 700;
            color: #fff;
        }

        .stat-label {
            font-size: 11px;
            color: rgba(255,255,255,0.5);
            margin-top: 4px;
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
        .form-input, .form-select {
            width: 100%;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            color: #fff;
            transition: all 0.2s ease;
        }

        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: #8b5cf6;
            background: rgba(255,255,255,0.08);
            box-shadow: 0 0 0 3px rgba(139,92,246,0.2);
        }

        .form-input::placeholder {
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
            background: linear-gradient(135deg, #10b981, #059669);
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
            box-shadow: 0 8px 20px rgba(16,185,129,0.4);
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

        /* Coupon Code Badge */
        .coupon-code-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(139,92,246,0.15);
            border: 1px solid rgba(139,92,246,0.3);
            border-radius: 40px;
            padding: 6px 16px;
            font-size: 13px;
            font-family: monospace;
            font-weight: 600;
            color: #a78bfa;
        }

        /* Usage Bar */
        .usage-bar-container {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 8px;
        }

        .usage-bar {
            flex: 1;
            height: 6px;
            background: rgba(255,255,255,0.1);
            border-radius: 6px;
            overflow: hidden;
        }

        .usage-fill {
            height: 100%;
            background: linear-gradient(90deg, #10b981, #34d399);
            border-radius: 6px;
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
        <a href="{{ route('admin.monetization.coupons') }}" class="back-link animate-fadeInUp">
            <i class="fas fa-arrow-left"></i> {{ __('Back to coupons') }}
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
                            <h2 class="text-2xl font-bold text-white">{{ __('Edit Coupon') }}</h2>
                            <p class="text-gray-400 text-sm mt-1">{{ __('Modify coupon details and settings') }}</p>
                        </div>
                    </div>
                    <div class="coupon-code-badge">
                        <i class="fas fa-ticket-alt"></i> {{ $coupon->code }}
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                
                <!-- Coupon Statistics -->
                <div class="stats-grid animate-fadeInUp delay-100">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-chart-line text-blue-400"></i></div>
                        <div class="stat-value">{{ $coupon->used_count }}</div>
                        <div class="stat-label">{{ __('Times Used') }}</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-chart-simple text-green-400"></i></div>
                        <div class="stat-value">{{ $coupon->max_uses ?? '∞' }}</div>
                        <div class="stat-label">{{ __('Max Uses') }}</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-percent text-purple-400"></i></div>
                        <div class="stat-value">
                            @if($coupon->type == 'percentage')
                                {{ $coupon->value }}%
                            @else
                                {{ number_format($coupon->value, 2) }} MAD
                            @endif
                        </div>
                        <div class="stat-label">{{ __('Discount Value') }}</div>
                    </div>
                </div>
                
                <!-- Usage Progress -->
                @if($coupon->max_uses)
                <div class="usage-bar-container animate-fadeInUp delay-200">
                    <div class="usage-bar">
                        <div class="usage-fill" style="width: {{ ($coupon->used_count / $coupon->max_uses) * 100 }}%"></div>
                    </div>
                    <span class="text-xs text-gray-400">{{ round(($coupon->used_count / $coupon->max_uses) * 100) }}%</span>
                </div>
                @endif
                
                <form method="POST" action="{{ route('admin.monetization.coupons-update', $coupon->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-grid">
                        
                        <!-- Colonne gauche -->
                        <div class="animate-fadeInLeft delay-300">
                            <div class="section-title">
                                <i class="fas fa-tag"></i>
                                <span>{{ __('Coupon Information') }}</span>
                            </div>
                            
                            <!-- Code -->
                            <div class="mb-4">
                                <label for="code" class="form-label">
                                    <i class="fas fa-barcode"></i>
                                    <span>{{ __('Coupon Code') }}</span>
                                    <span class="required">*</span>
                                </label>
                                <input type="text" name="code" id="code" value="{{ old('code', $coupon->code) }}" 
                                       class="form-input uppercase" placeholder="{{ __('SUMMER2024, WELCOME10') }}" required>
                                <div class="form-hint">
                                    <i class="fas fa-info-circle"></i>
                                    <span>{{ __('Unique code that customers will enter') }}</span>
                                </div>
                                @error('code') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                            </div>
                            
                            <!-- Type -->
                            <div class="mb-4">
                                <label for="type" class="form-label">
                                    <i class="fas fa-percent"></i>
                                    <span>{{ __('Discount Type') }}</span>
                                    <span class="required">*</span>
                                </label>
                                <select name="type" id="type" class="form-select" required>
                                    <option value="percentage" {{ old('type', $coupon->type) == 'percentage' ? 'selected' : '' }}>
                                        <i class="fas fa-percent"></i> {{ __('Percentage (%)') }}
                                    </option>
                                    <option value="fixed" {{ old('type', $coupon->type) == 'fixed' ? 'selected' : '' }}>
                                        <i class="fas fa-coins"></i> {{ __('Fixed amount (MAD)') }}
                                    </option>
                                </select>
                                @error('type') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                            </div>
                            
                            <!-- Value -->
                            <div class="mb-4">
                                <label for="value" class="form-label">
                                    <i class="fas fa-chart-line"></i>
                                    <span>{{ __('Discount Value') }}</span>
                                    <span class="required">*</span>
                                </label>
                                <input type="number" name="value" id="value" step="0.01" value="{{ old('value', $coupon->value) }}" 
                                       class="form-input" placeholder="{{ __('10, 20, 50...') }}" required>
                                @error('value') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                            </div>
                        </div>
                        
                        <!-- Colonne droite -->
                        <div class="animate-fadeInRight delay-300">
                            <div class="section-title">
                                <i class="fas fa-cog"></i>
                                <span>{{ __('Restrictions & Validity') }}</span>
                            </div>
                            
                            <!-- Minimum Order Amount -->
                            <div class="mb-4">
                                <label for="min_order_amount" class="form-label">
                                    <i class="fas fa-shopping-cart"></i>
                                    <span>{{ __('Minimum Order Amount') }}</span>
                                </label>
                                <input type="number" name="min_order_amount" id="min_order_amount" step="0.01" 
                                       value="{{ old('min_order_amount', $coupon->min_order_amount) }}" 
                                       class="form-input" placeholder="{{ __('Leave empty for no minimum') }}">
                                <div class="form-hint">
                                    <i class="fas fa-info-circle"></i>
                                    <span>{{ __('Minimum amount required to use this coupon') }}</span>
                                </div>
                                @error('min_order_amount') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                            </div>
                            
                            <!-- Maximum Uses -->
                            <div class="mb-4">
                                <label for="max_uses" class="form-label">
                                    <i class="fas fa-users"></i>
                                    <span>{{ __('Maximum Uses') }}</span>
                                </label>
                                <input type="number" name="max_uses" id="max_uses" value="{{ old('max_uses', $coupon->max_uses) }}" 
                                       class="form-input" placeholder="{{ __('Leave empty for unlimited') }}">
                                <div class="form-hint">
                                    <i class="fas fa-info-circle"></i>
                                    <span>{{ __('How many times this coupon can be used') }}</span>
                                </div>
                                @error('max_uses') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                            </div>
                            
                            <!-- Active -->
                            <div class="checkbox-wrapper">
                                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $coupon->is_active) ? 'checked' : '' }}>
                                <label for="is_active">
                                    <i class="fas fa-toggle-on text-green-400"></i>
                                    {{ __('Active (coupon can be used)') }}
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Date Range -->
                    <div class="form-grid mt-2">
                        <div class="animate-fadeInLeft delay-400">
                            <label for="starts_at" class="form-label">
                                <i class="fas fa-calendar-alt"></i>
                                <span>{{ __('Start Date') }}</span>
                            </label>
                            <input type="date" name="starts_at" id="starts_at" value="{{ old('starts_at', optional($coupon->starts_at)->format('Y-m-d')) }}" 
                                   class="form-input">
                            @error('starts_at') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                        </div>
                        <div class="animate-fadeInRight delay-400">
                            <label for="expires_at" class="form-label">
                                <i class="fas fa-calendar-times"></i>
                                <span>{{ __('Expiry Date') }}</span>
                            </label>
                            <input type="date" name="expires_at" id="expires_at" value="{{ old('expires_at', optional($coupon->expires_at)->format('Y-m-d')) }}" 
                                   class="form-input">
                            <div class="form-hint">
                                <i class="fas fa-info-circle"></i>
                                <span>{{ __('Coupon will expire after this date') }}</span>
                            </div>
                            @error('expires_at') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="form-divider"></div>
                    <div class="flex justify-end animate-fadeInUp delay-500">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> {{ __('Update Coupon') }}
                        </button>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>