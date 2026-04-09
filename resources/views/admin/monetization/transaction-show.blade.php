<x-admin-layout>
    <style>
        .transaction-container {
            max-width: 1000px;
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

        /* Transaction ID Badge */
        .transaction-id-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(139,92,246,0.15);
            border: 1px solid rgba(139,92,246,0.3);
            border-radius: 40px;
            padding: 6px 16px;
            font-size: 13px;
            font-weight: 500;
            color: #a78bfa;
            font-family: monospace;
        }

        /* Status Badge */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 16px;
            border-radius: 40px;
            font-size: 13px;
            font-weight: 600;
        }

        .status-completed {
            background: rgba(16,185,129,0.15);
            color: #34d399;
            border: 1px solid rgba(16,185,129,0.3);
        }

        .status-pending {
            background: rgba(245,158,11,0.15);
            color: #fbbf24;
            border: 1px solid rgba(245,158,11,0.3);
        }

        .status-failed {
            background: rgba(239,68,68,0.15);
            color: #f87171;
            border: 1px solid rgba(239,68,68,0.3);
        }

        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .info-card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 20px;
            padding: 20px;
            transition: all 0.2s ease;
        }

        .info-card:hover {
            background: rgba(255,255,255,0.05);
            border-color: rgba(139,92,246,0.3);
            transform: translateY(-2px);
        }

        .info-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255,255,255,0.5);
            margin-bottom: 12px;
        }

        .info-label i {
            font-size: 14px;
        }

        .info-value {
            font-size: 18px;
            font-weight: 700;
            color: #fff;
            word-break: break-word;
        }

        .info-sub {
            font-size: 12px;
            color: rgba(255,255,255,0.4);
            margin-top: 8px;
        }

        /* Payment Details Section */
        .details-card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 20px;
            overflow: hidden;
        }

        .details-header {
            padding: 16px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .details-header i {
            font-size: 18px;
            color: #a78bfa;
        }

        .details-header h3 {
            font-size: 16px;
            font-weight: 600;
            color: #fff;
            margin: 0;
        }

        .details-body {
            padding: 20px;
        }

        .json-preview {
            background: rgba(0,0,0,0.3);
            border-radius: 12px;
            padding: 16px;
            overflow-x: auto;
            font-family: 'Monaco', 'Menlo', monospace;
            font-size: 12px;
            color: #a78bfa;
            line-height: 1.5;
        }

        /* Pulse dot */
        .pulse-dot {
            width: 8px;
            height: 8px;
            background-color: #10b981;
            border-radius: 50%;
            display: inline-block;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.2); }
        }

        /* User Avatar */
        .user-avatar-large {
            width: 56px;
            height: 56px;
            border-radius: 18px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 700;
            color: white;
            margin-bottom: 12px;
        }
    </style>

    <div class="transaction-container">
        
        <!-- Back Button -->
        <a href="{{ route('admin.monetization.transactions') }}" class="back-link animate-fadeInUp">
            <i class="fas fa-arrow-left"></i> {{ __('Back to transactions') }}
        </a>
        
        <!-- Main Card -->
        <div class="main-card">
            <div class="card-header">
                <div class="flex flex-wrap justify-between items-center gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500/20 to-purple-500/20 flex items-center justify-center">
                            <i class="fas fa-receipt text-xl text-blue-400"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-white">{{ __('Transaction Details') }}</h2>
                            <p class="text-gray-400 text-sm mt-1">{{ __('Detailed information for transaction') }}</p>
                        </div>
                    </div>
                    <div class="transaction-id-badge">
                        <i class="fas fa-hashtag"></i> {{ $transaction->transaction_id }}
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                
                <!-- Transaction Status & User Info -->
                <div class="info-grid">
                    <div class="info-card animate-fadeInLeft delay-100">
                        <div class="user-avatar-large">
                            {{ substr($transaction->user->name ?? 'U', 0, 2) }}
                        </div>
                        <div class="info-label">
                            <i class="fas fa-user"></i>
                            <span>{{ __('Customer') }}</span>
                        </div>
                        <div class="info-value">{{ $transaction->user->name ?? __('N/A') }}</div>
                        <div class="info-sub">
                            <i class="fas fa-envelope"></i> {{ $transaction->user->email ?? __('N/A') }}
                        </div>
                    </div>
                    
                    <div class="info-card animate-fadeInUp delay-200">
                        <div class="info-label">
                            <i class="fas fa-credit-card"></i>
                            <span>{{ __('Payment Method') }}</span>
                        </div>
                        <div class="info-value">
                            @php
                                $methodIcon = match($transaction->payment_method) {
                                    'cmi' => '🏦',
                                    'payzone' => '💳',
                                    'stripe' => '⚡',
                                    'paypal' => '🅿️',
                                    default => '💰'
                                };
                            @endphp
                            {{ $methodIcon }} {{ ucfirst($transaction->payment_method) }}
                        </div>
                        <div class="info-sub">
                            <i class="fas fa-clock"></i> {{ $transaction->created_at->format('d/m/Y H:i:s') }}
                        </div>
                    </div>
                    
                    <div class="info-card animate-fadeInRight delay-300">
                        <div class="info-label">
                            <i class="fas fa-chart-line"></i>
                            <span>{{ __('Transaction Status') }}</span>
                        </div>
                        <div class="info-value">
                            <span class="status-badge 
                                {{ $transaction->status === 'completed' ? 'status-completed' : '' }}
                                {{ $transaction->status === 'pending' ? 'status-pending' : '' }}
                                {{ $transaction->status === 'failed' ? 'status-failed' : '' }}">
                                @if($transaction->status === 'completed')
                                    <span class="pulse-dot"></span>
                                    <i class="fas fa-check-circle"></i>
                                @elseif($transaction->status === 'pending')
                                    <i class="fas fa-clock"></i>
                                @else
                                    <i class="fas fa-times-circle"></i>
                                @endif
                                {{ ucfirst($transaction->status) }}
                            </span>
                        </div>
                        <div class="info-sub">
                            <i class="fas fa-calendar-alt"></i> {{ __('Processed on') }}: {{ $transaction->updated_at->format('d/m/Y H:i:s') }}
                        </div>
                    </div>
                </div>
                
                <!-- Amount Details -->
                <div class="info-grid animate-fadeInUp delay-400">
                    <div class="info-card">
                        <div class="info-label">
                            <i class="fas fa-tag"></i>
                            <span>{{ __('Original Amount') }}</span>
                        </div>
                        <div class="info-value">{{ number_format($transaction->amount, 2) }} MAD</div>
                    </div>
                    
                    @if($transaction->discount_amount > 0)
                    <div class="info-card">
                        <div class="info-label">
                            <i class="fas fa-percent"></i>
                            <span>{{ __('Discount Applied') }}</span>
                        </div>
                        <div class="info-value text-green-400">- {{ number_format($transaction->discount_amount, 2) }} MAD</div>
                        @if($transaction->coupon)
                            <div class="info-sub">
                                <i class="fas fa-ticket-alt"></i> {{ __('Coupon') }}: {{ $transaction->coupon->code }}
                            </div>
                        @endif
                    </div>
                    @endif
                    
                    <div class="info-card">
                        <div class="info-label">
                            <i class="fas fa-money-bill-wave"></i>
                            <span>{{ __('Final Amount') }}</span>
                        </div>
                        <div class="info-value text-purple-400">{{ number_format($transaction->final_amount, 2) }} MAD</div>
                    </div>
                </div>
                
                <!-- Payment Details Section -->
                <div class="details-card animate-scaleIn delay-400">
                    <div class="details-header">
                        <i class="fas fa-info-circle"></i>
                        <h3>{{ __('Payment Details') }}</h3>
                    </div>
                    <div class="details-body">
                        @if($transaction->payment_details)
                            <div class="json-preview">
                                <pre style="margin: 0; white-space: pre-wrap; word-break: break-word; color: #a78bfa;">{{ json_encode($transaction->payment_details, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                            </div>
                        @else
                            <div class="text-center py-8 text-gray-400">
                                <i class="fas fa-code fa-2x mb-2 opacity-30"></i>
                                <p>{{ __('No additional payment details available') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</x-admin-layout>