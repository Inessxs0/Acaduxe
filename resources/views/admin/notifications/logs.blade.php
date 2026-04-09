<x-admin-layout>
    <style>
        .logs-container {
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
            background: linear-gradient(135deg, rgba(255,255,255,0.08), rgba(255,255,255,0.02));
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
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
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

        .btn-purple {
            background: linear-gradient(135deg, #8b5cf6, #6d28d9);
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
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

        /* Table Styles */
        .logs-table {
            background: rgba(15, 25, 45, 0.4);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 20px;
            overflow: hidden;
        }

        .logs-table .overflow-x-auto {
            width: 100%;
            overflow-x: auto;
        }

        .logs-table table {
            width: 100%;
            min-width: 900px;
        }

        .logs-table thead tr {
            background: rgba(20, 30, 50, 0.6);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .logs-table th {
            padding: 14px 16px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255,255,255,0.6);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .logs-table td {
            padding: 14px 16px;
            color: rgba(255,255,255,0.85);
            border-bottom: 1px solid rgba(255,255,255,0.05);
            transition: all 0.2s ease;
        }

        .logs-table tbody tr {
            transition: all 0.2s ease;
            animation: slideIn 0.3s ease forwards;
            opacity: 0;
        }

        .logs-table tbody tr:hover {
            background: rgba(139, 92, 246, 0.08);
        }

        /* Type Badges */
        .channel-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 40px;
            font-size: 11px;
            font-weight: 600;
        }

        .channel-email {
            background: rgba(59,130,246,0.15);
            color: #60a5fa;
            border: 1px solid rgba(59,130,246,0.3);
        }

        .channel-sms {
            background: rgba(16,185,129,0.15);
            color: #34d399;
            border: 1px solid rgba(16,185,129,0.3);
        }

        .channel-push {
            background: rgba(139,92,246,0.15);
            color: #a78bfa;
            border: 1px solid rgba(139,92,246,0.3);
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

        .status-delivered {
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

        .status-opened {
            background: rgba(139,92,246,0.15);
            color: #a78bfa;
            border: 1px solid rgba(139,92,246,0.3);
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
            font-size: 11px;
            font-weight: 600;
            color: white;
        }

        /* Notification Link */
        .notification-link {
            color: #a78bfa;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .notification-link:hover {
            color: #c4b5fd;
            text-decoration: underline;
        }

        /* Error Message */
        .error-message {
            font-size: 10px;
            color: #f87171;
            margin-top: 4px;
            word-break: break-all;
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

    <div class="logs-container">
        
        <!-- Header -->
        <div class="flex flex-wrap justify-between items-center mb-6 animate-fadeInUp gap-4">
            <div class="page-header">
                <h2 class="text-2xl font-bold">{{ __('Notification Logs') }}</h2>
                <p class="text-gray-400 text-sm mt-1">{{ __('Monitor notification delivery status and history') }}</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.notifications.index') }}" class="btn-primary">
                    <i class="fas fa-bell"></i> {{ __('Notifications') }}
                </a>
                <a href="{{ route('admin.notifications.providers') }}" class="btn-purple">
                    <i class="fas fa-plug"></i> {{ __('Providers') }}
                </a>
            </div>
        </div>
        
        <!-- Statistiques -->
        <div class="stats-grid">
            <div class="stat-card animate-fadeInLeft delay-100">
                <div class="stat-icon"><i class="fas fa-check-circle text-green-400"></i></div>
                <div class="stat-number">{{ $logs->where('status', 'delivered')->count() }}</div>
                <div class="stat-label">{{ __('Delivered') }}</div>
            </div>
            <div class="stat-card animate-fadeInLeft delay-200">
                <div class="stat-icon"><i class="fas fa-clock text-yellow-400"></i></div>
                <div class="stat-number">{{ $logs->where('status', 'pending')->count() }}</div>
                <div class="stat-label">{{ __('Pending') }}</div>
            </div>
            <div class="stat-card animate-fadeInRight delay-300">
                <div class="stat-icon"><i class="fas fa-times-circle text-red-400"></i></div>
                <div class="stat-number">{{ $logs->where('status', 'failed')->count() }}</div>
                <div class="stat-label">{{ __('Failed') }}</div>
            </div>
            <div class="stat-card animate-fadeInRight delay-400">
                <div class="stat-icon"><i class="fas fa-envelope-open-text text-blue-400"></i></div>
                <div class="stat-number">{{ $logs->where('status', 'opened')->count() }}</div>
                <div class="stat-label">{{ __('Opened') }}</div>
            </div>
        </div>
        
        <!-- Tableau des logs -->
        <div class="logs-table animate-fadeInUp delay-100">
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr>
                            <th><i class="fas fa-calendar-alt"></i> {{ __('Date') }}</th>
                            <th><i class="fas fa-user"></i> {{ __('User') }}</th>
                            <th><i class="fas fa-bell"></i> {{ __('Notification') }}</th>
                            <th><i class="fas fa-tag"></i> {{ __('Channel') }}</th>
                            <th><i class="fas fa-envelope"></i> {{ __('Recipient') }}</th>
                            <th><i class="fas fa-info-circle"></i> {{ __('Status') }}</th>
                            <th><i class="fas fa-clock"></i> {{ __('Delivered At') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $index => $log)
                        <tr style="animation-delay: {{ $index * 0.02 }}s">
                            <td>
                                <div class="text-sm">
                                    <div>{{ $log->created_at->format('d/m/Y') }}</div>
                                    <div class="text-xs text-gray-500">{{ $log->created_at->format('H:i:s') }}</div>
                                </div>
                            </td>
                            <td>
                                @if($log->user)
                                    <div class="flex items-center gap-2">
                                        <div class="user-avatar">
                                            {{ substr($log->user->name, 0, 2) }}
                                        </div>
                                        <div>
                                            <div class="font-medium text-white">{{ $log->user->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $log->user->email }}</div>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-gray-500">-</span>
                                @endif
                            </td>
                            <td>
                                @if($log->notification)
                                    <a href="{{ route('admin.notifications.show', $log->notification_id) }}" class="notification-link">
                                        {{ Str::limit($log->notification->title, 35) }}
                                    </a>
                                @else
                                    <span class="text-gray-500">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="channel-badge 
                                    {{ $log->channel == 'email' ? 'channel-email' : '' }}
                                    {{ $log->channel == 'sms' ? 'channel-sms' : '' }}
                                    {{ $log->channel == 'push' ? 'channel-push' : '' }}">
                                    @if($log->channel == 'email') <i class="fas fa-envelope"></i>
                                    @elseif($log->channel == 'sms') <i class="fas fa-sms"></i>
                                    @else <i class="fas fa-bell"></i> @endif
                                    {{ strtoupper($log->channel) }}
                                </span>
                            </td>
                            <td>
                                <span class="font-mono text-xs">{{ $log->recipient }}</span>
                            </td>
                            <td>
                                <div>
                                    <span class="status-badge 
                                        {{ $log->status == 'delivered' ? 'status-delivered' : '' }}
                                        {{ $log->status == 'pending' ? 'status-pending' : '' }}
                                        {{ $log->status == 'failed' ? 'status-failed' : '' }}
                                        {{ $log->status == 'opened' ? 'status-opened' : '' }}">
                                        @if($log->status == 'delivered')
                                            <span class="pulse-dot"></span>
                                            <i class="fas fa-check-circle"></i>
                                        @elseif($log->status == 'pending')
                                            <i class="fas fa-clock"></i>
                                        @elseif($log->status == 'failed')
                                            <i class="fas fa-times-circle"></i>
                                        @else
                                            <i class="fas fa-envelope-open"></i>
                                        @endif
                                        {{ ucfirst($log->status) }}
                                    </span>
                                    @if($log->error_message)
                                        <div class="error-message" title="{{ $log->error_message }}">
                                            <i class="fas fa-exclamation-triangle"></i> {{ Str::limit($log->error_message, 40) }}
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="text-sm">
                                    @if($log->delivered_at)
                                        <div>{{ $log->delivered_at->format('d/m/Y') }}</div>
                                        <div class="text-xs text-gray-500">{{ $log->delivered_at->format('H:i:s') }}</div>
                                    @else
                                        <span class="text-gray-500">-</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-12">
                                <i class="fas fa-inbox fa-3x mb-3 opacity-30"></i>
                                <p class="text-gray-400">{{ __('No notification logs found.') }}</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pagination-container">
                {{ $logs->links() }}
            </div>
        </div>
        
    </div>
</x-admin-layout>