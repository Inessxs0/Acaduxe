<x-admin-layout>
    <style>
        .coupons-container {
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
            background: linear-gradient(135deg, rgba(172, 139, 255, 0.837), rgba(54, 18, 130, 0.563));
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
        .coupons-table {
            background: rgba(15, 25, 45, 0.4);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 20px;
            overflow: hidden;
        }

        .coupons-table .overflow-x-auto {
            width: 100%;
            overflow-x: auto;
        }

        .coupons-table table {
            width: 100%;
            min-width: 900px;
        }

        .coupons-table thead tr {
            background: rgba(20, 30, 50, 0.6);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .coupons-table th {
            padding: 14px 16px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255,255,255,0.6);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .coupons-table td {
            padding: 14px 16px;
            color: rgba(255,255,255,0.85);
            border-bottom: 1px solid rgba(255,255,255,0.05);
            transition: all 0.2s ease;
        }

        .coupons-table tbody tr {
            transition: all 0.2s ease;
            animation: slideIn 0.3s ease forwards;
            opacity: 0;
        }

        .coupons-table tbody tr:hover {
            background: rgba(139, 92, 246, 0.08);
        }

        /* Coupon Code Badge */
        .coupon-code {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(139,92,246,0.15);
            border: 1px solid rgba(139,92,246,0.3);
            border-radius: 40px;
            padding: 5px 14px;
            font-size: 12px;
            font-family: monospace;
            font-weight: 600;
            color: #a78bfa;
        }

        /* Type Badge */
        .type-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 12px;
            border-radius: 40px;
            font-size: 11px;
            font-weight: 600;
        }

        .type-percentage {
            background: rgba(16,185,129,0.15);
            color: #34d399;
            border: 1px solid rgba(16,185,129,0.3);
        }

        .type-fixed {
            background: rgba(59,130,246,0.15);
            color: #60a5fa;
            border: 1px solid rgba(59,130,246,0.3);
        }

        /* Status Badge */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 40px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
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

        /* Action Buttons */
        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            transition: all 0.2s ease;
            font-size: 14px;
            text-decoration: none;
        }

        .action-edit {
            background: rgba(245,158,11,0.15);
            color: #fbbf24;
        }
        .action-edit:hover {
            background: rgba(245,158,11,0.3);
            transform: scale(1.05);
        }

        .action-delete {
            background: rgba(239,68,68,0.15);
            color: #f87171;
        }
        .action-delete:hover {
            background: rgba(239,68,68,0.3);
            transform: scale(1.05);
        }

        /* Pagination */
        .pagination-container {
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        /* Usage Bar */
        .usage-bar-container {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .usage-bar {
            width: 60px;
            height: 4px;
            background: rgba(255,255,255,0.1);
            border-radius: 4px;
            overflow: hidden;
        }

        .usage-fill {
            height: 100%;
            background: linear-gradient(90deg, #10b981, #34d399);
            border-radius: 4px;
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

        /* Value highlight */
        .value-highlight {
            font-weight: 700;
            color: #fff;
        }
    </style>

    <div class="coupons-container">
        
        <!-- Header -->
        <div class="flex flex-wrap justify-between items-center mb-6 animate-fadeInUp gap-4">
            <div class="page-header">
                <h2 class="text-2xl font-bold">{{ __('Coupons Management') }}</h2>
                <p class="text-gray-400 text-sm mt-1">{{ __('Create and manage discount coupons for your platform') }}</p>
            </div>
            <a href="{{ route('admin.monetization.coupons-create') }}" class="btn-add">
                <i class="fas fa-plus"></i> {{ __('Create Coupon') }}
            </a>
        </div>
        
        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card animate-fadeInLeft delay-100">
                <div class="stat-icon"><i class="fas fa-ticket-alt text-purple-400"></i></div>
                <div class="stat-number">{{ $coupons->total() }}</div>
                <div class="stat-label">{{ __('Total Coupons') }}</div>
            </div>
            <div class="stat-card animate-fadeInLeft delay-200">
                <div class="stat-icon"><i class="fas fa-check-circle text-green-400"></i></div>
                <div class="stat-number">{{ $coupons->where('is_active', true)->count() }}</div>
                <div class="stat-label">{{ __('Active Coupons') }}</div>
            </div>
            <div class="stat-card animate-fadeInRight delay-300">
                <div class="stat-icon"><i class="fas fa-chart-line text-blue-400"></i></div>
                <div class="stat-number">{{ $coupons->sum('used_count') }}</div>
                <div class="stat-label">{{ __('Total Used') }}</div>
            </div>
            <div class="stat-card animate-fadeInRight delay-400">
                <div class="stat-icon"><i class="fas fa-percent text-yellow-400"></i></div>
                <div class="stat-number">{{ $coupons->avg('value') ?? 0 }}%</div>
                <div class="stat-label">{{ __('Avg Discount') }}</div>
            </div>
        </div>
        
        <!-- Coupons Table -->
        <div class="coupons-table animate-fadeInUp delay-100">
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr>
                            <th><i class="fas fa-barcode"></i> {{ __('Code') }}</th>
                            <th><i class="fas fa-tag"></i> {{ __('Type') }}</th>
                            <th><i class="fas fa-percent"></i> {{ __('Value') }}</th>
                            <th><i class="fas fa-shopping-cart"></i> {{ __('Min Order') }}</th>
                            <th><i class="fas fa-chart-line"></i> {{ __('Usage') }}</th>
                            <th><i class="fas fa-calendar-alt"></i> {{ __('Valid Period') }}</th>
                            <th><i class="fas fa-toggle-on"></i> {{ __('Status') }}</th>
                            <th><i class="fas fa-cogs"></i> {{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($coupons as $index => $coupon)
                        <tr style="animation-delay: {{ $index * 0.03 }}s">
                            <td>
                                <span class="coupon-code">
                                    <i class="fas fa-ticket-alt"></i> {{ $coupon->code }}
                                </span>
                            </td>
                            <td>
                                <span class="type-badge {{ $coupon->type == 'percentage' ? 'type-percentage' : 'type-fixed' }}">
                                    @if($coupon->type == 'percentage')
                                        <i class="fas fa-percent"></i> {{ __('Percentage') }}
                                    @else
                                        <i class="fas fa-coins"></i> {{ __('Fixed') }}
                                    @endif
                                </span>
                            </td>
                            <td>
                                <span class="value-highlight">
                                    @if($coupon->type == 'percentage')
                                        {{ $coupon->value }}%
                                    @else
                                        {{ number_format($coupon->value, 2) }} MAD
                                    @endif
                                </span>
                            </td>
                            <td>
                                @if($coupon->min_order_amount)
                                    <span>{{ number_format($coupon->min_order_amount, 2) }} MAD</span>
                                @else
                                    <span class="text-gray-500">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="usage-bar-container">
                                    <span>{{ $coupon->used_count }} / {{ $coupon->max_uses ?? '∞' }}</span>
                                    @if($coupon->max_uses)
                                        <div class="usage-bar">
                                            <div class="usage-fill" style="width: {{ ($coupon->used_count / $coupon->max_uses) * 100 }}%"></div>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="text-sm">
                                    @if($coupon->starts_at || $coupon->expires_at)
                                        <div>{{ $coupon->starts_at ? $coupon->starts_at->format('d/m/Y') : __('Always') }}</div>
                                        <div class="text-gray-500 text-xs">→</div>
                                        <div>{{ $coupon->expires_at ? $coupon->expires_at->format('d/m/Y') : __('∞') }}</div>
                                    @else
                                        <span class="text-green-400">{{ __('Always valid') }}</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <form action="{{ route('admin.monetization.coupons-toggle', $coupon->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="status-badge {{ $coupon->is_active ? 'status-active' : 'status-inactive' }}">
                                        @if($coupon->is_active)
                                            <span class="pulse-dot"></span>
                                            <i class="fas fa-check-circle"></i> {{ __('Active') }}
                                        @else
                                            <i class="fas fa-ban"></i> {{ __('Inactive') }}
                                        @endif
                                    </button>
                                </form>
                            </td>
                            <td>
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.monetization.coupons-edit', $coupon->id) }}" class="action-btn action-edit" title="{{ __('Edit') }}">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    <form action="{{ route('admin.monetization.coupons-delete', $coupon->id) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('Delete this coupon?') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn action-delete" title="{{ __('Delete') }}">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination-container">
                {{ $coupons->links() }}
            </div>
        </div>
        
    </div>
</x-admin-layout>