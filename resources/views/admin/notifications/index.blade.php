<x-admin-layout>
    <style>
        .notifications-container {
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

        /* Stat Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: linear-gradient(135deg, rgba(199, 176, 255, 0.866), rgba(39, 0, 93, 0.597));
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
            position: relative;
            overflow: hidden;
            padding: 18px 16px;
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
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            background: rgba(255,255,255,0.05);
            margin-bottom: 10px;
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
            font-size: 11px;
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
        .notifications-table {
            background: rgba(15, 25, 45, 0.4);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 20px;
            overflow: hidden;
        }

        .notifications-table .overflow-x-auto {
            width: 100%;
            overflow-x: auto;
        }

        .notifications-table table {
            width: 100%;
            min-width: 800px;
        }

        .notifications-table thead tr {
            background: rgba(20, 30, 50, 0.6);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .notifications-table th {
            padding: 14px 16px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255,255,255,0.6);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .notifications-table td {
            padding: 14px 16px;
            color: rgba(255,255,255,0.85);
            border-bottom: 1px solid rgba(255,255,255,0.05);
            transition: all 0.2s ease;
        }

        .notifications-table tbody tr {
            transition: all 0.2s ease;
            animation: slideIn 0.3s ease forwards;
            opacity: 0;
        }

        .notifications-table tbody tr:hover {
            background: rgba(139, 92, 246, 0.08);
        }

        /* Type Badges */
        .type-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 40px;
            font-size: 11px;
            font-weight: 600;
        }

        .type-email {
            background: rgba(59,130,246,0.15);
            color: #60a5fa;
            border: 1px solid rgba(59,130,246,0.3);
        }

        .type-sms {
            background: rgba(16,185,129,0.15);
            color: #34d399;
            border: 1px solid rgba(16,185,129,0.3);
        }

        .type-push {
            background: rgba(139,92,246,0.15);
            color: #a78bfa;
            border: 1px solid rgba(139,92,246,0.3);
        }

        .type-all {
            background: rgba(245,158,11,0.15);
            color: #fbbf24;
            border: 1px solid rgba(245,158,11,0.3);
        }

        /* Target Badge */
        .target-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 40px;
            font-size: 11px;
            font-weight: 500;
            background: rgba(255,255,255,0.08);
            color: rgba(255,255,255,0.7);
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

        .status-sent {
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

        .status-processing {
            background: rgba(59,130,246,0.15);
            color: #60a5fa;
            border: 1px solid rgba(59,130,246,0.3);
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

        /* Delivery Progress */
        .delivery-progress {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .delivery-bar {
            width: 60px;
            height: 4px;
            background: rgba(255,255,255,0.1);
            border-radius: 4px;
            overflow: hidden;
        }

        .delivery-fill {
            height: 100%;
            background: linear-gradient(90deg, #10b981, #34d399);
            border-radius: 4px;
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

    <div class="notifications-container">
        
        <!-- Header -->
        <div class="flex flex-wrap justify-between items-center mb-6 animate-fadeInUp gap-4">
            <div class="page-header">
                <h2 class="text-2xl font-bold">{{ __('Notifications') }}</h2>
                <p class="text-gray-400 text-sm mt-1">{{ __('Manage and monitor all system notifications') }}</p>
            </div>
            <a href="{{ route('admin.notifications.create') }}" class="btn-add">
                <i class="fas fa-plus"></i> {{ __('Send Notification') }}
            </a>
        </div>
        
        <!-- Statistiques -->
        <div class="stats-grid">
            <div class="stat-card animate-fadeInLeft delay-100">
                <div class="stat-icon"><i class="fas fa-bell text-blue-400"></i></div>
                <div class="stat-number">{{ $stats['total'] }}</div>
                <div class="stat-label">{{ __('Total Notifications') }}</div>
            </div>
            <div class="stat-card animate-fadeInLeft delay-200">
                <div class="stat-icon"><i class="fas fa-check-circle text-green-400"></i></div>
                <div class="stat-number">{{ $stats['sent'] }}</div>
                <div class="stat-label">{{ __('Sent') }}</div>
            </div>
            <div class="stat-card animate-fadeInRight delay-300">
                <div class="stat-icon"><i class="fas fa-clock text-yellow-400"></i></div>
                <div class="stat-number">{{ $stats['pending'] }}</div>
                <div class="stat-label">{{ __('Pending') }}</div>
            </div>
            <div class="stat-card animate-fadeInRight delay-400">
                <div class="stat-icon"><i class="fas fa-times-circle text-red-400"></i></div>
                <div class="stat-number">{{ $stats['failed'] }}</div>
                <div class="stat-label">{{ __('Failed') }}</div>
            </div>
            <div class="stat-card animate-fadeInUp delay-500">
                <div class="stat-icon"><i class="fas fa-envelope-open-text text-purple-400"></i></div>
                <div class="stat-number">{{ $stats['total_delivered'] }}</div>
                <div class="stat-label">{{ __('Delivered') }}</div>
            </div>
        </div>
        
        <!-- Tableau -->
        <div class="notifications-table animate-fadeInUp delay-100">
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr>
                            <th><i class="fas fa-calendar-alt"></i> {{ __('Date') }}</th>
                            <th><i class="fas fa-heading"></i> {{ __('Title') }}</th>
                            <th><i class="fas fa-tag"></i> {{ __('Type') }}</th>
                            <th><i class="fas fa-bullseye"></i> {{ __('Target') }}</th>
                            <th><i class="fas fa-chart-line"></i> {{ __('Status') }}</th>
                            <th><i class="fas fa-chart-simple"></i> {{ __('Delivery') }}</th>
                            <th><i class="fas fa-cogs"></i> {{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($notifications as $index => $notif)
                        <tr style="animation-delay: {{ $index * 0.03 }}s">
                            <td>
                                <div class="text-sm">
                                    <div>{{ $notif->created_at->format('d/m/Y') }}</div>
                                    <div class="text-xs text-gray-500">{{ $notif->created_at->format('H:i') }}</div>
                                </div>
                            </td>
                            <td>
                                <div class="font-medium text-white">{{ Str::limit($notif->title, 40) }}</div>
                                @if($notif->scheduled_at)
                                    <div class="text-xs text-gray-500 mt-1">
                                        <i class="fas fa-clock"></i> {{ __('Scheduled') }}: {{ $notif->scheduled_at->format('d/m/Y H:i') }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="type-badge 
                                    {{ $notif->type == 'email' ? 'type-email' : '' }}
                                    {{ $notif->type == 'sms' ? 'type-sms' : '' }}
                                    {{ $notif->type == 'push' ? 'type-push' : '' }}
                                    {{ $notif->type == 'all' ? 'type-all' : '' }}">
                                    @if($notif->type == 'email') <i class="fas fa-envelope"></i>
                                    @elseif($notif->type == 'sms') <i class="fas fa-sms"></i>
                                    @elseif($notif->type == 'push') <i class="fas fa-bell"></i>
                                    @else <i class="fas fa-globe"></i> @endif
                                    {{ strtoupper($notif->type) }}
                                </span>
                            </td>
                            <td>
                                <span class="target-badge">
                                    @if($notif->target == 'all') <i class="fas fa-globe"></i>
                                    @elseif($notif->target == 'students') <i class="fas fa-graduation-cap"></i>
                                    @elseif($notif->target == 'admins') <i class="fas fa-user-shield"></i>
                                    @else <i class="fas fa-user"></i> @endif
                                    {{ ucfirst($notif->target) }}
                                </span>
                            </td>
                            <td>
                                <span class="status-badge 
                                    {{ $notif->status == 'sent' ? 'status-sent' : '' }}
                                    {{ $notif->status == 'pending' ? 'status-pending' : '' }}
                                    {{ $notif->status == 'failed' ? 'status-failed' : '' }}
                                    {{ $notif->status == 'processing' ? 'status-processing' : '' }}">
                                    @if($notif->status == 'sent')
                                        <span class="pulse-dot"></span>
                                        <i class="fas fa-check-circle"></i>
                                    @elseif($notif->status == 'pending')
                                        <i class="fas fa-clock"></i>
                                    @elseif($notif->status == 'processing')
                                        <i class="fas fa-spinner fa-pulse"></i>
                                    @else
                                        <i class="fas fa-times-circle"></i>
                                    @endif
                                    {{ ucfirst($notif->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="delivery-progress">
                                    <span class="text-sm">{{ $notif->total_delivered }}/{{ $notif->total_sent }}</span>
                                    @if($notif->total_sent > 0)
                                        <div class="delivery-bar">
                                            <div class="delivery-fill" style="width: {{ ($notif->total_delivered / $notif->total_sent) * 100 }}%"></div>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <a href="{{ route('admin.notifications.show', $notif->id) }}" class="view-link" title="{{ __('View details') }}">
                                    <i class="fas fa-eye"></i> {{ __('View') }}
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination-container">
                {{ $notifications->links() }}
            </div>
        </div>
        
    </div>
</x-admin-layout>