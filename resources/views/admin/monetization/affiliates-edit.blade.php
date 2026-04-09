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

        /* Affiliate Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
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

        .form-input:disabled {
            background: rgba(255,255,255,0.02);
            color: rgba(255,255,255,0.4);
            cursor: not-allowed;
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

        /* User Info */
        .user-info-card {
            display: flex;
            align-items: center;
            gap: 16px;
            background: rgba(255,255,255,0.03);
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 20px;
        }

        .user-avatar {
            width: 56px;
            height: 56px;
            border-radius: 18px;
            background: linear-gradient(135deg, #8b5cf6, #3b82f6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 700;
            color: white;
        }

        .user-details h4 {
            font-size: 16px;
            font-weight: 600;
            color: #fff;
            margin-bottom: 4px;
        }

        .user-details p {
            font-size: 12px;
            color: rgba(255,255,255,0.5);
        }

        /* Affiliate Code */
        .affiliate-code {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(139,92,246,0.15);
            border: 1px solid rgba(139,92,246,0.3);
            border-radius: 40px;
            padding: 6px 16px;
            font-size: 12px;
            font-family: monospace;
            color: #a78bfa;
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
    </style>

    <div class="edit-container">
        
        <!-- Back Button -->
        <a href="{{ route('admin.monetization.affiliates') }}" class="back-link animate-fadeInUp">
            <i class="fas fa-arrow-left"></i> {{ __('Back to affiliates') }}
        </a>
        
        <!-- Main Card -->
        <div class="form-card">
            <div class="card-header">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center">
                        <i class="fas fa-user-edit text-xl text-purple-400"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">{{ __('Edit Affiliate') }}</h2>
                        <p class="text-gray-400 text-sm mt-1">{{ __('Modify affiliate settings and commission rate') }}</p>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                
                <!-- Affiliate Statistics -->
                <div class="stats-grid animate-fadeInUp delay-100">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-chart-line text-green-400"></i></div>
                        <div class="stat-value">{{ number_format($affiliate->total_earnings, 2) }} MAD</div>
                        <div class="stat-label">{{ __('Total Earnings') }}</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-hand-holding-usd text-blue-400"></i></div>
                        <div class="stat-value">{{ number_format($affiliate->withdrawn_amount, 2) }} MAD</div>
                        <div class="stat-label">{{ __('Withdrawn') }}</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-coins text-yellow-400"></i></div>
                        <div class="stat-value">{{ number_format($affiliate->available_earnings, 2) }} MAD</div>
                        <div class="stat-label">{{ __('Available') }}</div>
                    </div>
                </div>
                
                <!-- User Information -->
                <div class="user-info-card animate-fadeInLeft delay-200">
                    <div class="user-avatar">
                        {{ substr($affiliate->user->name ?? 'U', 0, 2) }}
                    </div>
                    <div class="user-details">
                        <h4>{{ $affiliate->user->name ?? __('Unknown User') }}</h4>
                        <p><i class="fas fa-envelope"></i> {{ $affiliate->user->email ?? __('N/A') }}</p>
                        <div class="mt-2">
                            <span class="affiliate-code">
                                <i class="fas fa-link"></i> {{ $affiliate->affiliate_code }}
                            </span>
                        </div>
                    </div>
                </div>
                
                <form method="POST" action="{{ route('admin.monetization.affiliates-update', $affiliate->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="animate-fadeInRight delay-300">
                        <div class="section-title">
                            <i class="fas fa-cog"></i>
                            <span>{{ __('Affiliate Settings') }}</span>
                        </div>
                        
                        <!-- Commission Rate -->
                        <div class="mb-4">
                            <label for="commission_rate" class="form-label">
                                <i class="fas fa-percent"></i>
                                <span>{{ __('Commission Rate (%)') }}</span>
                            </label>
                            <input type="number" step="0.1" min="0" max="100" name="commission_rate" id="commission_rate" 
                                   value="{{ old('commission_rate', $affiliate->commission_rate) }}" 
                                   class="form-input" required>
                            <div class="form-hint">
                                <i class="fas fa-info-circle"></i>
                                <span>{{ __('Percentage of each sale that goes to the affiliate') }}</span>
                            </div>
                            @error('commission_rate') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                        </div>
                        
                        <!-- Active Status -->
                        <div class="checkbox-wrapper">
                            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $affiliate->is_active) ? 'checked' : '' }}>
                            <label for="is_active">
                                <i class="fas fa-toggle-on text-green-400"></i>
                                {{ __('Active (affiliate can earn commissions)') }}
                            </label>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="form-divider"></div>
                    <div class="flex justify-end animate-fadeInUp delay-400">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> {{ __('Update Affiliate') }}
                        </button>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>