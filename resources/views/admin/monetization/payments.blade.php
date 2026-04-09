<x-admin-layout>
    <style>
        .payments-container {
            padding: 4px;
            width: 100%;
            max-width: 100%;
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

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-15px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .animate-fadeInUp { animation: fadeInUp 0.5s ease-out forwards; }
        .animate-fadeInLeft { animation: fadeInLeft 0.4s ease-out forwards; }
        .animate-fadeInRight { animation: fadeInRight 0.4s ease-out forwards; }
        .animate-slideIn { animation: slideIn 0.3s ease-out forwards; }

        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }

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

        /* Section Card */
        .section-card {
            background: rgba(15, 25, 45, 0.5);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.3s ease;
            margin-bottom: 28px;
        }

        .section-card:hover {
            border-color: rgba(139, 92, 246, 0.3);
        }

        .section-header {
            padding: 20px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            background: rgba(20, 30, 50, 0.4);
        }

        .section-body {
            padding: 24px;
        }

        /* Payment Method Item */
        .payment-method-item {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 16px 20px;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 16px;
            transition: all 0.2s ease;
        }

        .payment-method-item:hover {
            background: rgba(255,255,255,0.06);
            border-color: rgba(139, 92, 246, 0.3);
            transform: translateX(4px);
        }

        .payment-method-info {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 2;
        }

        .payment-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            background: linear-gradient(135deg, rgba(255,255,255,0.1), rgba(255,255,255,0.02));
            border: 1px solid rgba(255,255,255,0.1);
        }

        .payment-name {
            font-weight: 600;
            color: #fff;
            margin-bottom: 4px;
        }

        .payment-code {
            font-size: 11px;
            color: rgba(255,255,255,0.4);
            font-family: monospace;
        }

        /* Toggle Switch */
        .toggle-switch {
            position: relative;
            display: inline-flex;
            align-items: center;
            cursor: pointer;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .toggle-slider {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 26px;
            background: rgba(255,255,255,0.1);
            border-radius: 34px;
            transition: 0.3s;
            cursor: pointer;
        }

        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 20px;
            width: 20px;
            left: 3px;
            bottom: 3px;
            background-color: rgba(255,255,255,0.5);
            border-radius: 50%;
            transition: 0.3s;
        }

        input:checked + .toggle-slider {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        input:checked + .toggle-slider:before {
            transform: translateX(24px);
            background-color: white;
        }

        .toggle-label {
            margin-left: 10px;
            font-size: 13px;
            color: rgba(255,255,255,0.7);
        }

        /* Order Input */
        .order-input {
            width: 80px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            padding: 8px 12px;
            font-size: 13px;
            color: #fff;
            text-align: center;
        }

        .order-input:focus {
            outline: none;
            border-color: #8b5cf6;
        }

        /* Buttons */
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

        /* Transactions Table */
        .transactions-table {
            background: rgba(15, 25, 45, 0.4);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 20px;
            overflow: hidden;
        }

        .transactions-table .overflow-x-auto {
            width: 100%;
            overflow-x: auto;
        }

        .transactions-table table {
            width: 100%;
            min-width: 700px;
        }

        .transactions-table thead tr {
            background: rgba(20, 30, 50, 0.6);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .transactions-table th {
            padding: 14px 16px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255,255,255,0.6);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .transactions-table td {
            padding: 14px 16px;
            color: rgba(255,255,255,0.85);
            border-bottom: 1px solid rgba(255,255,255,0.05);
            transition: all 0.2s ease;
        }

        .transactions-table tbody tr:hover {
            background: rgba(139, 92, 246, 0.08);
        }

        /* Status Badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 40px;
            font-size: 11px;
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

        /* View Link */
        .view-link {
            color: #a78bfa;
            font-size: 13px;
            text-decoration: none;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .view-link:hover {
            color: #c4b5fd;
            gap: 8px;
        }

        /* View all link */
        .view-all-link {
            color: #a78bfa;
            font-size: 13px;
            text-decoration: none;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .view-all-link:hover {
            color: #c4b5fd;
            gap: 10px;
        }

        /* Pagination */
        .pagination-container {
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        /* Pulse dot */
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
    </style>

    <div class="payments-container">
        
        <!-- Header -->
        <div class="flex flex-wrap justify-between items-center mb-8 animate-fadeInUp gap-4">
            <div class="page-header">
                <h2 class="text-2xl font-bold">{{ __('Payment Methods') }}</h2>
                <p class="text-gray-400 text-sm mt-1">{{ __('Activate or reorder payment methods used by your platform') }}</p>
            </div>
            <a href="{{ route('admin.monetization.index') }}" class="back-link">
                <i class="fas fa-arrow-left"></i> {{ __('Back to monetization dashboard') }}
            </a>
        </div>
        
        <!-- Payment Methods Section -->
        <div class="section-card animate-fadeInUp delay-100">
            <div class="section-header">
                <div class="flex items-center gap-2">
                    <i class="fas fa-credit-card text-purple-400"></i>
                    <h3 class="font-semibold text-white">{{ __('Configure Payment Methods') }}</h3>
                </div>
            </div>
            <div class="section-body">
                <form method="POST" action="{{ route('admin.monetization.payment-methods-update') }}">
                    @csrf
                    <div class="space-y-3">
                        @foreach($paymentMethods as $index => $method)
                            <div class="payment-method-item animate-slideIn" style="animation-delay: {{ $index * 0.05 }}s">
                                <div class="payment-method-info">
                                    <div class="payment-icon">
                                        @php
                                            $icon = match($method->code) {
                                                'cmi' => '🏦',
                                                'payzone' => '💳',
                                                'stripe' => '⚡',
                                                'paypal' => '🅿️',
                                                default => '💰'
                                            };
                                        @endphp
                                        {{ $icon }}
                                    </div>
                                    <div>
                                        <div class="payment-name">{{ $method->name }}</div>
                                        <div class="payment-code">{{ $method->code }}</div>
                                    </div>
                                </div>
                                
                                <div class="flex items-center gap-4">
                                    <label class="toggle-switch">
                                        <input type="hidden" name="methods[{{ $method->id }}][is_active]" value="0">
                                        <input type="checkbox" name="methods[{{ $method->id }}][is_active]" value="1" {{ $method->is_active ? 'checked' : '' }}>
                                        <span class="toggle-slider"></span>
                                        <span class="toggle-label">{{ __('Active') }}</span>
                                    </label>
                                </div>
                                
                                <div>
                                    <label class="text-xs text-gray-400 block mb-1">{{ __('Order') }}</label>
                                    <input type="number" name="methods[{{ $method->id }}][order]" 
                                           value="{{ old('methods.'.$method->id.'.order', $method->order) }}" 
                                           class="order-input">
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex justify-end mt-6 pt-4 border-t border-white/10">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> {{ __('Update Payment Methods') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Recent Transactions Section -->
        <div class="section-card animate-fadeInUp delay-200">
            <div class="section-header">
                <div class="flex justify-between items-center flex-wrap gap-4">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-history text-blue-400"></i>
                        <h3 class="font-semibold text-white">{{ __('Recent Transactions') }}</h3>
                    </div>
                    <a href="{{ route('admin.monetization.transactions') }}" class="view-all-link">
                        <i class="fas fa-eye"></i> {{ __('View all transactions') }} <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="section-body p-0">
                <div class="transactions-table">
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-hashtag"></i> {{ __('ID') }}</th>
                                    <th><i class="fas fa-user"></i> {{ __('User') }}</th>
                                    <th><i class="fas fa-money-bill"></i> {{ __('Amount') }}</th>
                                    <th><i class="fas fa-info-circle"></i> {{ __('Status') }}</th>
                                    <th><i class="fas fa-credit-card"></i> {{ __('Method') }}</th>
                                    <th><i class="fas fa-cogs"></i> {{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $index => $transaction)
                                <tr style="animation-delay: {{ $index * 0.03 }}s">
                                    <td class="font-mono text-sm">{{ $transaction->transaction_id }}</td>
                                    <td>
                                        <div class="flex items-center gap-2">
                                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500/20 to-purple-500/20 flex items-center justify-center text-xs font-semibold text-white">
                                                {{ substr($transaction->user->name ?? 'U', 0, 2) }}
                                            </div>
                                            <span>{{ $transaction->user->name ?? __('N/A') }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="font-semibold text-white">{{ number_format($transaction->final_amount, 2) }} MAD</span>
                                    </td>
                                    <td>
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
                                    </td>
                                    <td>{{ ucfirst($transaction->payment_method) }}</td>
                                    <td>
                                        <a href="{{ route('admin.monetization.transaction-show', $transaction->id) }}" class="view-link">
                                            <i class="fas fa-eye"></i> {{ __('View') }}
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-12">
                                        <i class="fas fa-receipt fa-3x mb-3 opacity-30"></i>
                                        <p class="text-gray-400">{{ __('No transactions found.') }}</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="pagination-container">
                        {{ $transactions->links() }}
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</x-admin-layout>