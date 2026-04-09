<x-admin-layout>
    <style>
        .affiliates-container {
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

        /* Buttons */
        .btn-add {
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

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(59,130,246,0.3);
        }

        /* Table Styles */
        .affiliates-table {
            background: rgba(15, 25, 45, 0.4);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 20px;
            overflow: hidden;
        }

        .affiliates-table .overflow-x-auto {
            width: 100%;
            overflow-x: auto;
        }

        .affiliates-table table {
            width: 100%;
            min-width: 700px;
        }

        .affiliates-table thead tr {
            background: rgba(20, 30, 50, 0.6);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .affiliates-table th {
            padding: 14px 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255,255,255,0.6);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .affiliates-table td {
            padding: 14px 20px;
            color: rgba(255,255,255,0.85);
            border-bottom: 1px solid rgba(255,255,255,0.05);
            transition: all 0.2s ease;
        }

        .affiliates-table tbody tr {
            transition: all 0.2s ease;
            animation: slideIn 0.3s ease forwards;
            opacity: 0;
        }

        .affiliates-table tbody tr:hover {
            background: rgba(139, 92, 246, 0.08);
        }

        /* User Avatar */
        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
            color: white;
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

        .status-active {
            background: rgba(16,185,129,0.15);
            color: #34d399;
            border: 1px solid rgba(16,185,129,0.3);
        }

        .status-inactive {
            background: rgba(239,68,68,0.15);
            color: #f87171;
            border: 1px solid rgba(239,68,68,0.3);
        }

        /* Edit Link */
        .edit-link {
            color: #a78bfa;
            font-size: 13px;
            text-decoration: none;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .edit-link:hover {
            color: #c4b5fd;
            gap: 8px;
        }

        /* Pagination */
        .pagination-container {
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,0.08);
            margin-top: 20px;
        }

        /* Commission Badge */
        .commission-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: rgba(139,92,246,0.15);
            border: 1px solid rgba(139,92,246,0.3);
            border-radius: 40px;
            padding: 4px 12px;
            font-size: 12px;
            font-weight: 600;
            color: #a78bfa;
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

    <div class="affiliates-container">
        
        <!-- Header -->
        <div class="flex flex-wrap justify-between items-center mb-6 animate-fadeInUp gap-4">
            <div class="page-header">
                <h2 class="text-2xl font-bold">{{ __('Affiliates') }}</h2>
                <p class="text-gray-400 text-sm mt-1">{{ __('Manage affiliate partners and their commissions') }}</p>
            </div>
            <a href="{{ route('admin.monetization.affiliates-create') }}" class="btn-add">
                <i class="fas fa-plus"></i> {{ __('Add Affiliate') }}
            </a>
        </div>
        
        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card animate-fadeInLeft delay-100">
                <div class="stat-icon"><i class="fas fa-handshake text-purple-400"></i></div>
                <div class="stat-number">{{ $affiliates->total() }}</div>
                <div class="stat-label">{{ __('Total Affiliates') }}</div>
            </div>
            <div class="stat-card animate-fadeInLeft delay-200">
                <div class="stat-icon"><i class="fas fa-user-check text-green-400"></i></div>
                <div class="stat-number">{{ $affiliates->where('is_active', true)->count() }}</div>
                <div class="stat-label">{{ __('Active Affiliates') }}</div>
            </div>
            <div class="stat-card animate-fadeInRight delay-300">
                <div class="stat-icon"><i class="fas fa-coins text-yellow-400"></i></div>
                <div class="stat-number">{{ number_format($affiliates->sum('total_earnings'), 2) }} MAD</div>
                <div class="stat-label">{{ __('Total Earnings') }}</div>
            </div>
            <div class="stat-card animate-fadeInRight delay-400">
                <div class="stat-icon"><i class="fas fa-chart-line text-blue-400"></i></div>
                <div class="stat-number">{{ number_format($affiliates->sum('total_earnings') - $affiliates->sum('withdrawn_amount'), 2) }} MAD</div>
                <div class="stat-label">{{ __('Available Balance') }}</div>
            </div>
        </div>
        
        <!-- Affiliates Table -->
        <div class="affiliates-table animate-fadeInUp delay-100">
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr>
                            <th><i class="fas fa-user"></i> {{ __('Affiliate') }}</th>
                            <th><i class="fas fa-percent"></i> {{ __('Commission') }}</th>
                            <th><i class="fas fa-chart-line"></i> {{ __('Total Earnings') }}</th>
                            <th><i class="fas fa-hand-holding-usd"></i> {{ __('Withdrawn') }}</th>
                            <th><i class="fas fa-coins"></i> {{ __('Available') }}</th>
                            <th><i class="fas fa-toggle-on"></i> {{ __('Status') }}</th>
                            <th><i class="fas fa-cogs"></i> {{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($affiliates as $index => $affiliate)
                        <tr style="animation-delay: {{ $index * 0.05 }}s">
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="user-avatar">
                                        {{ substr($affiliate->user->name ?? 'U', 0, 2) }}
                                    </div>
                                    <div>
                                        <div class="font-medium text-white">{{ $affiliate->user->name ?? __('Unknown') }}</div>
                                        <div class="text-xs text-gray-400">{{ $affiliate->user->email ?? __('N/A') }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="commission-badge">
                                    <i class="fas fa-percent"></i> {{ $affiliate->commission_rate }}%
                                </span>
                            </td>
                            <td>
                                <span class="font-semibold text-white">{{ number_format($affiliate->total_earnings, 2) }} MAD</span>
                            </td>
                            <td>
                                <span class="text-gray-400">{{ number_format($affiliate->withdrawn_amount, 2) }} MAD</span>
                            </td>
                            <td>
                                <span class="text-green-400">{{ number_format($affiliate->available_earnings, 2) }} MAD</span>
                            </td>
                            <td>
                                <span class="status-badge {{ $affiliate->is_active ? 'status-active' : 'status-inactive' }}">
                                    @if($affiliate->is_active)
                                        <span class="pulse-dot"></span>
                                        <i class="fas fa-check-circle"></i>
                                        {{ __('Active') }}
                                    @else
                                        <i class="fas fa-ban"></i>
                                        {{ __('Inactive') }}
                                    @endif
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.monetization.affiliates-edit', $affiliate->id) }}" class="edit-link">
                                    <i class="fas fa-pencil-alt"></i> {{ __('Edit') }}
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-12">
                                <i class="fas fa-handshake fa-3x mb-3 opacity-30"></i>
                                <p class="text-gray-400">{{ __('No affiliates yet') }}</p>
                                <a href="{{ route('admin.monetization.affiliates-create') }}" class="inline-flex items-center gap-2 mt-3 text-purple-400 hover:text-purple-300">
                                    <i class="fas fa-plus"></i> {{ __('Add your first affiliate') }}
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pagination-container">
                {{ $affiliates->links() }}
            </div>
        </div>
        
    </div>
</x-admin-layout>