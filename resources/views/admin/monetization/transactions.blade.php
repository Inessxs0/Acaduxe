<x-admin-layout>
    <style>
        .transactions-container {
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

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-15px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .animate-fadeInUp { animation: fadeInUp 0.5s ease-out forwards; }
        .animate-fadeInLeft { animation: fadeInLeft 0.4s ease-out forwards; }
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

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.08), rgba(255,255,255,0.02));
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
            position: relative;
            overflow: hidden;
            padding: 18px 20px;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6, #ec4899);
            transform: translateX(-100%);
            transition: transform 0.5s ease;
        }

        .stat-card:hover::before {
            transform: translateX(0);
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 30px -15px rgba(0, 0, 0, 0.4);
            border-color: rgba(139, 92, 246, 0.3);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            background: linear-gradient(135deg, rgba(255,255,255,0.1), rgba(255,255,255,0.02));
            border: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 12px;
        }

        .stat-number {
            font-size: 28px;
            font-weight: 800;
            background: linear-gradient(135deg, #fff, #e0d4ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.2;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 500;
            color: rgba(255,255,255,0.6);
            margin-top: 4px;
        }

        /* Table Styles */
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

        .transactions-table tbody tr {
            transition: all 0.2s ease;
            animation: slideIn 0.3s ease forwards;
            opacity: 0;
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

        /* User Avatar */
        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
            color: white;
        }

        /* Pagination */
        .pagination-container {
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,0.08);
            margin-top: 20px;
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

        /* Transaction ID */
        .transaction-id {
            font-family: monospace;
            font-size: 12px;
            background: rgba(255,255,255,0.05);
            padding: 4px 8px;
            border-radius: 8px;
            display: inline-block;
        }
    </style>

    <div class="transactions-container">
        
        <!-- Header -->
        <div class="flex flex-wrap justify-between items-center mb-6 animate-fadeInUp gap-4">
            <div class="page-header">
                <h2 class="text-2xl font-bold">{{ __('Transactions') }}</h2>
                <p class="text-gray-400 text-sm mt-1">{{ __('Review all payment transactions from your learners') }}</p>
            </div>
            <a href="{{ route('admin.monetization.index') }}" class="back-link">
                <i class="fas fa-arrow-left"></i> {{ __('Back to monetization dashboard') }}
            </a>
        </div>
        
        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card animate-fadeInLeft delay-100">
                <div class="stat-icon"><i class="fas fa-chart-line text-blue-400"></i></div>
                <div class="stat-number">{{ number_format($stats['total'] ?? 0, 2) }} MAD</div>
                <div class="stat-label">{{ __('Total Revenue') }}</div>
            </div>
            <div class="stat-card animate-fadeInLeft delay-200">
                <div class="stat-icon"><i class="fas fa-exchange-alt text-green-400"></i></div>
                <div class="stat-number">{{ $stats['count'] ?? 0 }}</div>
                <div class="stat-label">{{ __('Total Transactions') }}</div>
            </div>
            <div class="stat-card animate-fadeInRight delay-300">
                <div class="stat-icon"><i class="fas fa-clock text-yellow-400"></i></div>
                <div class="stat-number">{{ $stats['pending'] ?? 0 }}</div>
                <div class="stat-label">{{ __('Pending') }}</div>
            </div>
            <div class="stat-card animate-fadeInRight delay-400">
                <div class="stat-icon"><i class="fas fa-times-circle text-red-400"></i></div>
                <div class="stat-number">{{ $stats['failed'] ?? 0 }}</div>
                <div class="stat-label">{{ __('Failed') }}</div>
            </div>
        </div>
        
        <!-- Transactions Table -->
        <div class="transactions-table animate-fadeInUp delay-100">
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag"></i> {{ __('ID') }}</th>
                            <th><i class="fas fa-user"></i> {{ __('User') }}</th>
                            <th><i class="fas fa-money-bill"></i> {{ __('Amount') }}</th>
                            <th><i class="fas fa-info-circle"></i> {{ __('Status') }}</th>
                            <th><i class="fas fa-credit-card"></i> {{ __('Payment Method') }}</th>
                            <th><i class="fas fa-calendar-alt"></i> {{ __('Date') }}</th>
                            <th><i class="fas fa-cogs"></i> {{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $index => $transaction)
                        <tr style="animation-delay: {{ $index * 0.03 }}s">
                            <td>
                                <span class="transaction-id">{{ $transaction->transaction_id }}</span>
                            </td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <div class="user-avatar">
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
                            <td>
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
                            </td>
                            <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.monetization.transaction-show', $transaction->id) }}" class="view-link">
                                    <i class="fas fa-eye"></i> {{ __('View') }}
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-12">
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
</x-admin-layout>