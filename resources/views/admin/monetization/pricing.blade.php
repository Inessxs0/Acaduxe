<x-admin-layout>
    <style>
        .pricing-container {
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

        /* Header */
        .page-header h2 {
            font-family: 'Syne', sans-serif;
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #fff, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Back Link */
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

        /* Pricing Items */
        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .pricing-item {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 20px;
            padding: 20px;
            transition: all 0.2s ease;
        }

        .pricing-item:hover {
            background: rgba(255,255,255,0.05);
            border-color: rgba(139,92,246,0.3);
            transform: translateY(-2px);
        }

        .pricing-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            background: linear-gradient(135deg, rgba(255,255,255,0.1), rgba(255,255,255,0.02));
            border: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 16px;
        }

        .pricing-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 600;
            color: rgba(255,255,255,0.8);
            margin-bottom: 12px;
        }

        .pricing-label i {
            color: #a78bfa;
            font-size: 14px;
        }

        .pricing-input {
            width: 100%;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            color: #fff;
            transition: all 0.2s ease;
        }

        .pricing-input:focus {
            outline: none;
            border-color: #8b5cf6;
            background: rgba(255,255,255,0.08);
            box-shadow: 0 0 0 3px rgba(139,92,246,0.2);
        }

        .pricing-currency {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,0.4);
            font-size: 13px;
            pointer-events: none;
        }

        .input-wrapper {
            position: relative;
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

        /* Hint Text */
        .form-hint {
            font-size: 11px;
            color: rgba(255,255,255,0.35);
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        @media (max-width: 768px) {
            .pricing-grid {
                grid-template-columns: 1fr;
            }
            .card-body {
                padding: 20px;
            }
        }
    </style>

    <div class="pricing-container">
        
        <!-- Header -->
        <div class="flex flex-wrap justify-between items-center mb-8 animate-fadeInUp gap-4">
            <div class="page-header">
                <h2 class="text-2xl font-bold">{{ __('Manage Pricing') }}</h2>
                <p class="text-gray-400 text-sm mt-1">{{ __('Configure product prices and subscription plans') }}</p>
            </div>
            <a href="{{ route('admin.monetization.index') }}" class="back-link">
                <i class="fas fa-arrow-left"></i> {{ __('Back to monetization dashboard') }}
            </a>
        </div>
        
        <!-- Main Card -->
        <div class="form-card">
            <div class="card-header">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-green-500/20 to-emerald-500/20 flex items-center justify-center">
                        <i class="fas fa-dollar-sign text-xl text-green-400"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">{{ __('Pricing Configuration') }}</h2>
                        <p class="text-gray-400 text-sm mt-1">{{ __('Update your product prices and subscription fees') }}</p>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <form method="POST" action="{{ route('admin.monetization.pricing.update') }}">
                    @csrf
                    
                    <div class="pricing-grid">
                        <!-- Single Report -->
                        <div class="pricing-item animate-scaleIn delay-100">
                            <div class="pricing-icon">
                                <i class="fas fa-file-alt text-blue-400"></i>
                            </div>
                            <div class="pricing-label">
                                <i class="fas fa-file-invoice"></i>
                                <span>{{ __('Single Report') }}</span>
                            </div>
                            <div class="input-wrapper">
                                <input type="number" step="0.01" name="single_report" 
                                       value="{{ old('single_report', $currentPrices['single_report']) }}" 
                                       class="pricing-input" required>
                                <span class="pricing-currency">MAD</span>
                            </div>
                            <div class="form-hint">
                                <i class="fas fa-info-circle"></i>
                                <span>{{ __('Price for a one-time report purchase') }}</span>
                            </div>
                        </div>
                        
                        <!-- Premium Report -->
                        <div class="pricing-item animate-scaleIn delay-200">
                            <div class="pricing-icon">
                                <i class="fas fa-star text-yellow-400"></i>
                            </div>
                            <div class="pricing-label">
                                <i class="fas fa-crown"></i>
                                <span>{{ __('Premium Report') }}</span>
                            </div>
                            <div class="input-wrapper">
                                <input type="number" step="0.01" name="premium_report" 
                                       value="{{ old('premium_report', $currentPrices['premium_report']) }}" 
                                       class="pricing-input" required>
                                <span class="pricing-currency">MAD</span>
                            </div>
                            <div class="form-hint">
                                <i class="fas fa-info-circle"></i>
                                <span>{{ __('Price for detailed premium report') }}</span>
                            </div>
                        </div>
                        
                        <!-- Monthly Subscription -->
                        <div class="pricing-item animate-scaleIn delay-300">
                            <div class="pricing-icon">
                                <i class="fas fa-calendar-alt text-purple-400"></i>
                            </div>
                            <div class="pricing-label">
                                <i class="fas fa-calendar-week"></i>
                                <span>{{ __('Monthly Subscription') }}</span>
                            </div>
                            <div class="input-wrapper">
                                <input type="number" step="0.01" name="subscription_monthly" 
                                       value="{{ old('subscription_monthly', $currentPrices['subscription_monthly']) }}" 
                                       class="pricing-input" required>
                                <span class="pricing-currency">MAD</span>
                            </div>
                            <div class="form-hint">
                                <i class="fas fa-info-circle"></i>
                                <span>{{ __('Monthly subscription price') }}</span>
                            </div>
                        </div>
                        
                        <!-- Yearly Subscription -->
                        <div class="pricing-item animate-scaleIn delay-400">
                            <div class="pricing-icon">
                                <i class="fas fa-calendar-alt text-green-400"></i>
                            </div>
                            <div class="pricing-label">
                                <i class="fas fa-calendar-year"></i>
                                <span>{{ __('Yearly Subscription') }}</span>
                            </div>
                            <div class="input-wrapper">
                                <input type="number" step="0.01" name="subscription_yearly" 
                                       value="{{ old('subscription_yearly', $currentPrices['subscription_yearly']) }}" 
                                       class="pricing-input" required>
                                <span class="pricing-currency">MAD</span>
                            </div>
                            <div class="form-hint">
                                <i class="fas fa-info-circle"></i>
                                <span>{{ __('Yearly subscription price (save 20%)') }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Summary Section -->
                    <div class="animate-fadeInUp delay-500">
                        <div class="section-title">
                            <i class="fas fa-chart-line"></i>
                            <span>{{ __('Pricing Summary') }}</span>
                        </div>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div class="bg-white/5 rounded-xl p-3 text-center">
                                <div class="text-2xl font-bold text-blue-400">
                                    {{ number_format($currentPrices['single_report'], 0) }} MAD
                                </div>
                                <div class="text-xs text-gray-400 mt-1">{{ __('Single Report') }}</div>
                            </div>
                            <div class="bg-white/5 rounded-xl p-3 text-center">
                                <div class="text-2xl font-bold text-yellow-400">
                                    {{ number_format($currentPrices['premium_report'], 0) }} MAD
                                </div>
                                <div class="text-xs text-gray-400 mt-1">{{ __('Premium Report') }}</div>
                            </div>
                            <div class="bg-white/5 rounded-xl p-3 text-center">
                                <div class="text-2xl font-bold text-purple-400">
                                    {{ number_format($currentPrices['subscription_monthly'], 0) }} MAD
                                </div>
                                <div class="text-xs text-gray-400 mt-1">{{ __('Monthly') }}</div>
                            </div>
                            <div class="bg-white/5 rounded-xl p-3 text-center">
                                <div class="text-2xl font-bold text-green-400">
                                    {{ number_format($currentPrices['subscription_yearly'], 0) }} MAD
                                </div>
                                <div class="text-xs text-gray-400 mt-1">{{ __('Yearly') }}</div>
                                <div class="text-xs text-green-400">
                                    {{ round((1 - $currentPrices['subscription_yearly'] / ($currentPrices['subscription_monthly'] * 12)) * 100) }}% savings
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="form-divider"></div>
                    <div class="flex justify-end animate-fadeInUp delay-600">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> {{ __('Save Pricing') }}
                        </button>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>