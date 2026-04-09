<x-admin-layout>
    <style>
        .ip-container {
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

        /* Textarea */
        .form-textarea {
            width: 100%;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 14px;
            padding: 14px 16px;
            font-size: 13px;
            font-family: 'Monaco', 'Menlo', monospace;
            color: #fff;
            transition: all 0.2s ease;
            resize: vertical;
        }

        .form-textarea:focus {
            outline: none;
            border-color: #8b5cf6;
            background: rgba(255,255,255,0.08);
            box-shadow: 0 0 0 3px rgba(139,92,246,0.2);
        }

        .form-textarea::placeholder {
            color: rgba(255,255,255,0.3);
            font-family: monospace;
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

        .form-hint i {
            font-size: 10px;
        }

        /* Status Badge */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 40px;
            font-size: 13px;
            font-weight: 600;
        }

        .status-active {
            background: rgba(16,185,129,0.15);
            color: #34d399;
            border: 1px solid rgba(16,185,129,0.3);
        }

        .status-warning {
            background: rgba(245,158,11,0.15);
            color: #fbbf24;
            border: 1px solid rgba(245,158,11,0.3);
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

        /* Current IP Section */
        .current-ip-card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
            padding: 20px;
            margin-top: 28px;
        }

        .current-ip-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 600;
            color: #fff;
            margin-bottom: 16px;
        }

        .current-ip-value {
            background: rgba(0,0,0,0.3);
            border: 1px solid rgba(139,92,246,0.3);
            border-radius: 12px;
            padding: 12px 16px;
            font-family: monospace;
            font-size: 14px;
            color: #a78bfa;
            word-break: break-all;
        }

        .current-ip-hint {
            font-size: 11px;
            color: rgba(255,255,255,0.35);
            margin-top: 12px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Divider */
        .form-divider {
            margin: 24px 0;
            border-top: 1px solid rgba(255,255,255,0.08);
        }
    </style>

    <div class="ip-container">
        
        <!-- Back Button -->
        <a href="{{ route('admin.security.index') }}" class="back-link animate-fadeInUp">
            <i class="fas fa-arrow-left"></i> {{ __('Back to security') }}
        </a>
        
        <!-- Main Card -->
        <div class="form-card">
            <div class="card-header">
                <div class="header-icon">
                    <i class="fas fa-globe text-blue-400"></i>
                </div>
                <div class="header-title">{{ __('IP Allowlist Configuration') }}</div>
                <div class="header-subtitle">
                    {{ __('Restrict admin panel access to specific IP addresses for enhanced security') }}
                </div>
            </div>
            
            <div class="card-body">
                <form method="POST" action="{{ route('admin.security.ip-allowlist.update') }}">
                    @csrf
                    
                    <!-- Allowed IPs Textarea -->
                    <div class="mb-5">
                        <label class="form-label">
                            <i class="fas fa-network-wired"></i>
                            <span>{{ __('Allowed IP Addresses') }}</span>
                        </label>
                        <textarea name="ips" rows="6" class="form-textarea" 
                                  placeholder="192.168.1.1&#10;10.0.0.1&#10;::1&#10;203.0.113.0">{{ implode("\n", $allowedIps) }}</textarea>
                        <div class="form-hint">
                            <i class="fas fa-info-circle"></i>
                            <span>{{ __('One IP address per line. Supports IPv4 and IPv6. Leave empty to allow all IPs.') }}</span>
                        </div>
                    </div>
                    
                    <!-- Status and Submit -->
                    <div class="flex flex-wrap justify-between items-center gap-4">
                        <div>
                            @if(count($allowedIps) > 0)
                                <div class="status-badge status-active">
                                    <i class="fas fa-check-circle"></i>
                                    {{ count($allowedIps) }} {{ __('IP(s) authorized') }}
                                </div>
                            @else
                                <div class="status-badge status-warning">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    {{ __('No IP restriction - All IPs allowed') }}
                                </div>
                            @endif
                        </div>
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> {{ __('Save Configuration') }}
                        </button>
                    </div>
                </form>
                
                <!-- Current IP Section -->
                <div class="form-divider"></div>
                
                <div class="current-ip-card animate-fadeInUp delay-200">
                    <div class="current-ip-title">
                        <i class="fas fa-laptop-code text-purple-400"></i>
                        <span>{{ __('Your Current IP Address') }}</span>
                    </div>
                    <div class="current-ip-value">
                        <i class="fas fa-network-wired mr-2"></i> {{ request()->ip() }}
                    </div>
                    <div class="current-ip-hint">
                        <i class="fas fa-info-circle"></i>
                        <span>{{ __('Make sure to include this IP if you are restricting access, otherwise you will be locked out.') }}</span>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</x-admin-layout>