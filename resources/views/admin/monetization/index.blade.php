<x-admin-layout>
    <style>
        .monetization-container {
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

        /* Stat Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: linear-gradient(135deg, rgba(214, 207, 255, 0.878), rgba(2, 0, 114, 0.396));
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

        /* Chart Card */
        .chart-card {
            background: rgba(15, 25, 45, 0.5);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.3s ease;
            margin-bottom: 28px;
        }

        .chart-card:hover {
            border-color: rgba(139, 92, 246, 0.3);
            transform: translateY(-2px);
        }

        .chart-header {
            padding: 16px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .chart-header i {
            font-size: 20px;
            color: #3b82f6;
        }

        .chart-header h3 {
            font-size: 16px;
            font-weight: 600;
            color: #fff;
            margin: 0;
        }

        .chart-body {
            padding: 20px;
        }

        /* Info Cards */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 24px;
            margin-bottom: 28px;
        }

        .info-card {
            background: rgba(15, 25, 45, 0.5);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .info-card:hover {
            border-color: rgba(139, 92, 246, 0.3);
            transform: translateY(-2px);
        }

        .info-card-header {
            padding: 16px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-card-header i {
            font-size: 18px;
        }

        .info-card-header h3 {
            font-size: 15px;
            font-weight: 600;
            color: #fff;
            margin: 0;
        }

        .info-card-body {
            padding: 20px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-size: 13px;
            color: rgba(255,255,255,0.6);
        }

        .info-value {
            font-size: 13px;
            font-weight: 600;
            color: #fff;
        }

        /* Quick Actions */
        .quick-action {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .quick-action:last-child {
            border-bottom: none;
        }

        .quick-action span {
            font-size: 13px;
            color: rgba(255,255,255,0.7);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quick-action i {
            font-size: 14px;
        }

        .quick-action:hover {
            transform: translateX(5px);
        }

        .quick-action:hover span {
            color: #a78bfa;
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

        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            border: none;
            border-radius: 12px;
            padding: 10px 24px;
            font-size: 13px;
            font-weight: 600;
            color: white;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(59,130,246,0.3);
        }

        .btn-success {
            background: linear-gradient(135deg, #10b981, #059669);
            border: none;
            border-radius: 12px;
            padding: 10px 24px;
            font-size: 13px;
            font-weight: 600;
            color: white;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16,185,129,0.3);
        }

        .btn-purple {
            background: linear-gradient(135deg, #8b5cf6, #6d28d9);
            border: none;
            border-radius: 12px;
            padding: 10px 24px;
            font-size: 13px;
            font-weight: 600;
            color: white;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-purple:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(139,92,246,0.3);
        }

        /* View all link */
        .view-all-link {
            color: #a78bfa;
            font-size: 12px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .view-all-link:hover {
            color: #c4b5fd;
            gap: 8px;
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

    <div class="monetization-container">
        
        <!-- Header -->
        <div class="flex flex-wrap justify-between items-center mb-8 animate-fadeInUp gap-4">
            <div class="page-header">
                <h2 class="text-2xl font-bold">{{ __('Revenue Dashboard') }}</h2>
                <p class="text-gray-400 text-sm mt-1">{{ __('Monitor platform revenue and financial metrics') }}</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.monetization.pricing') }}" class="btn-primary">
                    <i class="fas fa-dollar-sign"></i> {{ __('Manage Prices') }}
                </a>
                <a href="{{ route('admin.monetization.coupons') }}" class="btn-success">
                    <i class="fas fa-tag"></i> {{ __('Coupons') }}
                </a>
                <a href="{{ route('admin.monetization.affiliates') }}" class="btn-purple">
                    <i class="fas fa-handshake"></i> {{ __('Affiliates') }}
                </a>
            </div>
        </div>
        
        <!-- Cartes statistiques -->
        <div class="stats-grid">
            <div class="stat-card animate-fadeInLeft delay-100">
                <div class="stat-icon"><i class="fas fa-chart-line text-blue-400"></i></div>
                <div class="stat-number">{{ number_format($totalRevenue, 2) }} MAD</div>
                <div class="stat-label">{{ __('Total Revenue') }}</div>
            </div>
            <div class="stat-card animate-fadeInLeft delay-200">
                <div class="stat-icon"><i class="fas fa-exchange-alt text-green-400"></i></div>
                <div class="stat-number">{{ $totalTransactions }}</div>
                <div class="stat-label">{{ __('Transactions') }}</div>
            </div>
            <div class="stat-card animate-fadeInRight delay-300">
                <div class="stat-icon"><i class="fas fa-calculator text-yellow-400"></i></div>
                <div class="stat-number">{{ number_format($averageOrderValue, 2) }} MAD</div>
                <div class="stat-label">{{ __('Average Order Value') }}</div>
            </div>
            <div class="stat-card animate-fadeInRight delay-400">
                <div class="stat-icon"><i class="fas fa-ticket-alt text-purple-400"></i></div>
                <div class="stat-number">{{ $couponStats['active_coupons'] }}</div>
                <div class="stat-label">{{ __('Active Coupons') }}</div>
            </div>
        </div>
        
        <!-- Graphique des revenus mensuels -->
        <div class="chart-card animate-fadeInUp delay-100">
            <div class="chart-header">
                <i class="fas fa-chart-line"></i>
                <h3>{{ __('Monthly Revenue') }}</h3>
            </div>
            <div class="chart-body">
                <canvas id="revenueChart" height="100"></canvas>
            </div>
        </div>
        
        <!-- Statistiques des coupons et affiliés -->
        <div class="info-grid">
            <div class="info-card animate-fadeInLeft delay-200">
                <div class="info-card-header">
                    <i class="fas fa-ticket-alt text-green-400"></i>
                    <h3>{{ __('Coupons Statistics') }}</h3>
                </div>
                <div class="info-card-body">
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-list"></i> {{ __('Total coupons') }}</span>
                        <span class="info-value">{{ $couponStats['total_coupons'] }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-check-circle"></i> {{ __('Active coupons') }}</span>
                        <span class="info-value">{{ $couponStats['active_coupons'] }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-chart-line"></i> {{ __('Total used') }}</span>
                        <span class="info-value">{{ $couponStats['total_used'] }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-percent"></i> {{ __('Total discount given') }}</span>
                        <span class="info-value">{{ number_format($couponStats['total_discount'], 2) }} MAD</span>
                    </div>
                </div>
            </div>
            
            <div class="info-card animate-fadeInRight delay-200">
                <div class="info-card-header">
                    <i class="fas fa-handshake text-purple-400"></i>
                    <h3>{{ __('Affiliates Statistics') }}</h3>
                </div>
                <div class="info-card-body">
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-users"></i> {{ __('Total affiliates') }}</span>
                        <span class="info-value">{{ $affiliateStats['total_affiliates'] }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-user-check"></i> {{ __('Active affiliates') }}</span>
                        <span class="info-value">{{ $affiliateStats['active_affiliates'] }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-coins"></i> {{ __('Total earnings') }}</span>
                        <span class="info-value">{{ number_format($affiliateStats['total_earnings'], 2) }} MAD</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-money-bill-wave"></i> {{ __('Withdrawn') }}</span>
                        <span class="info-value">{{ number_format($affiliateStats['total_withdrawn'], 2) }} MAD</span>
                    </div>
                </div>
            </div>
            
            <div class="info-card animate-scaleIn delay-300">
                <div class="info-card-header">
                    <i class="fas fa-bolt text-yellow-400"></i>
                    <h3>{{ __('Quick Actions') }}</h3>
                </div>
                <div class="info-card-body">
                    <a href="{{ route('admin.monetization.coupons-create') }}" class="quick-action">
                        <span><i class="fas fa-plus-circle text-green-400"></i> {{ __('Create new coupon') }}</span>
                        <i class="fas fa-arrow-right text-gray-500"></i>
                    </a>
                    <a href="{{ route('admin.monetization.affiliates-create') }}" class="quick-action">
                        <span><i class="fas fa-user-plus text-purple-400"></i> {{ __('Add affiliate') }}</span>
                        <i class="fas fa-arrow-right text-gray-500"></i>
                    </a>
                    <a href="{{ route('admin.monetization.payments') }}" class="quick-action">
                        <span><i class="fas fa-credit-card text-blue-400"></i> {{ __('Manage payment methods') }}</span>
                        <i class="fas fa-arrow-right text-gray-500"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Dernières transactions -->
        <div class="transactions-table animate-fadeInUp delay-300">
            <div style="padding: 16px 20px; border-bottom: 1px solid rgba(255,255,255,0.08);">
                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-history text-blue-400"></i>
                        <h3 class="font-bold text-white">{{ __('Recent Transactions') }}</h3>
                    </div>
                    <a href="{{ route('admin.monetization.transactions') }}" class="view-all-link">
                        {{ __('View all') }} <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr>
                            <th><i class="fas fa-calendar-alt"></i> {{ __('Date') }}</th>
                            <th><i class="fas fa-user"></i> {{ __('User') }}</th>
                            <th><i class="fas fa-money-bill"></i> {{ __('Amount') }}</th>
                            <th><i class="fas fa-info-circle"></i> {{ __('Status') }}</th>
                            <th><i class="fas fa-credit-card"></i> {{ __('Payment Method') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTransactions as $transaction)
                        <tr>
                            <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $transaction->user->name ?? 'N/A' }}</td>
                            <td>
                                <span class="font-semibold text-white">{{ number_format($transaction->final_amount, 2) }} MAD</span>
                            </td>
                            <td>
                                <span class="status-badge 
                                    {{ $transaction->status == 'completed' ? 'status-completed' : '' }}
                                    {{ $transaction->status == 'pending' ? 'status-pending' : '' }}
                                    {{ $transaction->status == 'failed' ? 'status-failed' : '' }}">
                                    @if($transaction->status == 'completed')
                                        <span class="pulse-dot"></span>
                                        <i class="fas fa-check-circle"></i>
                                    @elseif($transaction->status == 'pending')
                                        <i class="fas fa-clock"></i>
                                    @else
                                        <i class="fas fa-times-circle"></i>
                                    @endif
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </td>
                            <td>{{ ucfirst($transaction->payment_method) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-gray-400">
                                <i class="fas fa-receipt fa-2x mb-2 opacity-30"></i>
                                <p>{{ __('No transactions yet') }}</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('revenueChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json(array_column($monthlyRevenue, 'month')),
                datasets: [{
                    label: 'Revenue (MAD)',
                    data: @json(array_column($monthlyRevenue, 'revenue')),
                    borderColor: '#8b5cf6',
                    backgroundColor: 'rgba(139, 92, 246, 0.1)',
                    borderWidth: 2,
                    pointBackgroundColor: '#a78bfa',
                    pointBorderColor: '#fff',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        labels: {
                            color: '#fff',
                            font: { size: 11 }
                        }
                    }
                },
                scales: {
                    y: {
                        grid: { color: 'rgba(255,255,255,0.05)' },
                        ticks: { color: 'rgba(255,255,255,0.6)' }
                    },
                    x: {
                        grid: { color: 'rgba(255,255,255,0.05)' },
                        ticks: { color: 'rgba(255,255,255,0.6)' }
                    }
                }
            }
        });
    </script>
</x-admin-layout>