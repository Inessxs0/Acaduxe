<x-admin-layout>
    <style>
        .session-container {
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
        .main-card {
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

        /* Header Icon */
        .header-icon {
            width: 56px;
            height: 56px;
            border-radius: 18px;
            background: linear-gradient(135deg, rgba(59,130,246,0.2), rgba(139,92,246,0.2));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 16px;
        }

        .header-title {
            font-family: 'Syne', sans-serif;
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(135deg, #fff, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
        }

        .header-subtitle {
            font-size: 13px;
            color: rgba(255,255,255,0.5);
            line-height: 1.5;
        }

        /* Form Section */
        .form-section {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 24px;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 16px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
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

        /* Input Group */
        .input-group {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .form-input {
            width: 120px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            color: #fff;
            transition: all 0.2s ease;
            text-align: center;
        }

        .form-input:focus {
            outline: none;
            border-color: #8b5cf6;
            background: rgba(255,255,255,0.08);
            box-shadow: 0 0 0 3px rgba(139,92,246,0.2);
        }

        .input-suffix {
            font-size: 13px;
            color: rgba(255,255,255,0.5);
        }

        /* Hint Text */
        .form-hint {
            font-size: 11px;
            color: rgba(255,255,255,0.35);
            margin-top: 12px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .form-hint i {
            font-size: 10px;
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

        /* Info Section */
        .info-section {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
            padding: 24px;
        }

        .info-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 16px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 16px;
        }

        .info-title i {
            color: #fbbf24;
        }

        .info-message {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            background: rgba(0,0,0,0.2);
            border-radius: 12px;
            color: rgba(255,255,255,0.5);
            font-size: 13px;
        }

        .info-message i {
            font-size: 20px;
            color: #fbbf24;
        }

        /* Current Value Badge */
        .current-value {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(139,92,246,0.15);
            border: 1px solid rgba(139,92,246,0.3);
            border-radius: 40px;
            padding: 6px 14px;
            font-size: 13px;
            font-weight: 500;
            color: #a78bfa;
            margin-bottom: 20px;
        }

        /* Divider */
        .form-divider {
            margin: 24px 0;
            border-top: 1px solid rgba(255,255,255,0.08);
        }
    </style>

    <div class="session-container">
        
        <!-- Back Button -->
        <a href="{{ route('admin.security.index') }}" class="back-link animate-fadeInUp">
            <i class="fas fa-arrow-left"></i> {{ __('Back to security') }}
        </a>
        
        <!-- Main Card -->
        <div class="main-card">
            <div class="card-header">
                <div class="header-icon">
                    <i class="fas fa-clock text-blue-400"></i>
                </div>
                <div class="header-title">{{ __('Session Settings') }}</div>
                <div class="header-subtitle">
                    {{ __('Configure session timeout and security parameters') }}
                </div>
            </div>
            
            <div class="card-body">
                
                <!-- Current Value Badge -->
                <div class="current-value animate-fadeInLeft delay-100">
                    <i class="fas fa-info-circle"></i>
                    {{ __('Current session lifetime') }}: <strong>{{ $sessionLifetime }} {{ __('minutes') }}</strong>
                    ({{ round($sessionLifetime / 60, 1) }} {{ __('hours') }})
                </div>
                
                <form method="POST" action="{{ route('admin.security.session.update') }}">
                    @csrf
                    
                    <!-- Session Lifetime Section -->
                    <div class="form-section animate-fadeInUp delay-200">
                        <div class="section-title">
                            <i class="fas fa-hourglass-half"></i>
                            <span>{{ __('Session Configuration') }}</span>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="fas fa-clock"></i>
                                <span>{{ __('Session Lifetime') }}</span>
                            </label>
                            <div class="input-group">
                                <input type="number" name="lifetime" value="{{ $sessionLifetime }}" 
                                       min="1" max="1440" class="form-input" required>
                                <span class="input-suffix">{{ __('minutes') }}</span>
                            </div>
                            <div class="form-hint">
                                <i class="fas fa-info-circle"></i>
                                <span>{{ __('Default: 120 minutes (2 hours). Maximum: 1440 minutes (24 hours).') }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="flex justify-end animate-fadeInRight delay-300">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> {{ __('Save Settings') }}
                        </button>
                    </div>
                </form>
                
                <!-- Divider -->
                <div class="form-divider"></div>
                
                <!-- Active Sessions Section -->
                <div class="info-section animate-fadeInUp delay-400">
                    <div class="info-title">
                        <i class="fas fa-users"></i>
                        <span>{{ __('Current Active Sessions') }}</span>
                    </div>
                    <div class="info-message">
                        <i class="fas fa-tools"></i>
                        <div>
                            {{ __('This feature will be available in a future version.') }}
                            <br>
                            <span style="font-size: 11px;">{{ __('Track and manage all active user sessions in real-time.') }}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Recommendations -->
                <div class="info-section animate-fadeInUp delay-500" style="margin-top: 20px;">
                    <div class="info-title">
                        <i class="fas fa-lightbulb text-yellow-400"></i>
                        <span>{{ __('Security Recommendations') }}</span>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-start gap-3 text-sm text-gray-400">
                            <i class="fas fa-check-circle text-green-400 mt-0.5"></i>
                            <span>{{ __('Set session lifetime between 15 and 120 minutes for better security') }}</span>
                        </div>
                        <div class="flex items-start gap-3 text-sm text-gray-400">
                            <i class="fas fa-check-circle text-green-400 mt-0.5"></i>
                            <span>{{ __('Enable 2FA for all administrator accounts') }}</span>
                        </div>
                        <div class="flex items-start gap-3 text-sm text-gray-400">
                            <i class="fas fa-check-circle text-green-400 mt-0.5"></i>
                            <span>{{ __('Regularly review active sessions and audit logs') }}</span>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</x-admin-layout>