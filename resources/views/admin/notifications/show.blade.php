<x-admin-layout>
    <style>
        .notification-container {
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
        }

        .card-header {
            padding: 20px 28px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            background: rgba(20, 30, 50, 0.4);
        }

        .card-body {
            padding: 28px;
        }

        /* Notification Badge */
        .notification-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(139,92,246,0.15);
            border: 1px solid rgba(139,92,246,0.3);
            border-radius: 40px;
            padding: 6px 16px;
            font-size: 12px;
            font-weight: 500;
            color: #a78bfa;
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

        /* Message Card */
        .message-card {
            background: rgba(255,255,255,0.03);
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 20px;
        }

        .message-title {
            font-size: 22px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 16px;
        }

        .message-content {
            color: rgba(255,255,255,0.85);
            line-height: 1.6;
            white-space: pre-line;
        }

        /* Info Cards */
        .info-card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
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
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-value {
            font-size: 13px;
            font-weight: 600;
            color: #fff;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-top: 16px;
        }

        .stat-item {
            background: rgba(255,255,255,0.03);
            border-radius: 16px;
            padding: 16px;
            text-align: center;
            transition: all 0.2s ease;
        }

        .stat-item:hover {
            background: rgba(255,255,255,0.06);
            transform: translateY(-2px);
        }

        .stat-number {
            font-size: 28px;
            font-weight: 800;
            background: linear-gradient(135deg, #fff, #e0d4ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            font-size: 11px;
            color: rgba(255,255,255,0.5);
            margin-top: 4px;
        }

        /* Logs Table */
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
            min-width: 600px;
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
        }

        .logs-table td {
            padding: 14px 16px;
            color: rgba(255,255,255,0.85);
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .logs-table tbody tr:hover {
            background: rgba(139, 92, 246, 0.08);
        }

        /* Log Status Badge */
        .log-status {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 40px;
            font-size: 11px;
            font-weight: 500;
        }

        .log-delivered {
            background: rgba(16,185,129,0.15);
            color: #34d399;
        }

        .log-failed {
            background: rgba(239,68,68,0.15);
            color: #f87171;
        }

        .log-opened {
            background: rgba(139,92,246,0.15);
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

        /* User Avatar */
        .user-avatar-sm {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 600;
            color: white;
            margin-right: 8px;
        }
    </style>

    <div class="notification-container">
        
        <!-- Back Button -->
        <a href="{{ route('admin.notifications.index') }}" class="back-link animate-fadeInUp">
            <i class="fas fa-arrow-left"></i> {{ __('Back to notifications') }}
        </a>
        
        <!-- Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Colonne gauche - Message -->
            <div class="lg:col-span-2 animate-fadeInLeft delay-100">
                <div class="main-card">
                    <div class="card-header">
                        <div class="flex items-center justify-between flex-wrap gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500/20 to-purple-500/20 flex items-center justify-center">
                                    <i class="fas fa-bell text-xl text-blue-400"></i>
                                </div>
                                <div>
                                    <h2 class="text-2xl font-bold text-white">{{ $notification->title }}</h2>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="notification-badge">
                                            <i class="fas fa-hashtag"></i> ID: {{ $notification->id }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <span class="status-badge 
                                    {{ $notification->status == 'sent' ? 'status-sent' : '' }}
                                    {{ $notification->status == 'pending' ? 'status-pending' : '' }}
                                    {{ $notification->status == 'processing' ? 'status-processing' : '' }}
                                    {{ $notification->status == 'failed' ? 'status-failed' : '' }}">
                                    @if($notification->status == 'sent')
                                        <span class="pulse-dot"></span>
                                        <i class="fas fa-check-circle"></i>
                                    @elseif($notification->status == 'pending')
                                        <i class="fas fa-clock"></i>
                                    @elseif($notification->status == 'processing')
                                        <i class="fas fa-spinner fa-pulse"></i>
                                    @else
                                        <i class="fas fa-times-circle"></i>
                                    @endif
                                    {{ ucfirst($notification->status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Message -->
                        <div class="message-card">
                            <div class="message-title">
                                <i class="fas fa-envelope-open-text mr-2 text-purple-400"></i>
                                {{ $notification->title }}
                            </div>
                            <div class="message-content">
                                {{ $notification->message }}
                            </div>
                        </div>

                        @if($notification->image_url)
                            <div class="mt-4">
                                <img src="{{ $notification->image_url }}" alt="Notification image" class="max-w-full rounded-lg">
                            </div>
                        @endif

                        @if($notification->action_url)
                            <div class="mt-4">
                                <a href="{{ $notification->action_url }}" target="_blank" class="inline-flex items-center gap-2 text-purple-400 hover:text-purple-300 transition">
                                    <i class="fas fa-external-link-alt"></i>
                                    {{ __('Action Link') }}: {{ Str::limit($notification->action_url, 50) }}
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Colonne droite - Détails -->
            <div class="animate-fadeInRight delay-200">
                <div class="main-card">
                    <div class="card-header">
                        <h3 class="font-bold text-white flex items-center gap-2">
                            <i class="fas fa-info-circle text-purple-400"></i>
                            {{ __('Notification Details') }}
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="info-card">
                            <div class="info-row">
                                <span class="info-label"><i class="fas fa-tag"></i> {{ __('Type') }}</span>
                                <span class="type-badge 
                                    {{ $notification->type == 'email' ? 'type-email' : '' }}
                                    {{ $notification->type == 'sms' ? 'type-sms' : '' }}
                                    {{ $notification->type == 'push' ? 'type-push' : '' }}
                                    {{ $notification->type == 'all' ? 'type-all' : '' }}">
                                    @if($notification->type == 'email') <i class="fas fa-envelope"></i>
                                    @elseif($notification->type == 'sms') <i class="fas fa-sms"></i>
                                    @elseif($notification->type == 'push') <i class="fas fa-bell"></i>
                                    @else <i class="fas fa-globe"></i> @endif
                                    {{ strtoupper($notification->type) }}
                                </span>
                            </div>
                            <div class="info-row">
                                <span class="info-label"><i class="fas fa-bullseye"></i> {{ __('Target') }}</span>
                                <span class="info-value">
                                    @if($notification->target == 'all') <i class="fas fa-globe"></i>
                                    @elseif($notification->target == 'students') <i class="fas fa-graduation-cap"></i>
                                    @elseif($notification->target == 'admins') <i class="fas fa-user-shield"></i>
                                    @else <i class="fas fa-users"></i> @endif
                                    {{ ucfirst($notification->target) }}
                                </span>
                            </div>
                            <div class="info-row">
                                <span class="info-label"><i class="fas fa-user"></i> {{ __('Created by') }}</span>
                                <span class="info-value">{{ $notification->creator->name ?? 'N/A' }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label"><i class="fas fa-calendar-alt"></i> {{ __('Created') }}</span>
                                <span class="info-value">{{ $notification->created_at->format('d/m/Y H:i:s') }}</span>
                            </div>
                            @if($notification->scheduled_at)
                            <div class="info-row">
                                <span class="info-label"><i class="fas fa-clock"></i> {{ __('Scheduled') }}</span>
                                <span class="info-value">{{ $notification->scheduled_at->format('d/m/Y H:i:s') }}</span>
                            </div>
                            @endif
                            @if($notification->sent_at)
                            <div class="info-row">
                                <span class="info-label"><i class="fas fa-paper-plane"></i> {{ __('Sent') }}</span>
                                <span class="info-value">{{ $notification->sent_at->format('d/m/Y H:i:s') }}</span>
                            </div>
                            @endif
                        </div>

                        <!-- Statistics -->
                        <div class="info-card">
                            <h4 class="font-bold text-white mb-3 flex items-center gap-2">
                                <i class="fas fa-chart-line text-green-400"></i>
                                {{ __('Delivery Statistics') }}
                            </h4>
                            <div class="stats-grid">
                                <div class="stat-item">
                                    <div class="stat-number">{{ $notification->total_sent }}</div>
                                    <div class="stat-label"><i class="fas fa-paper-plane"></i> {{ __('Sent') }}</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">{{ $notification->total_delivered }}</div>
                                    <div class="stat-label"><i class="fas fa-check-circle"></i> {{ __('Delivered') }}</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">{{ $notification->total_failed }}</div>
                                    <div class="stat-label"><i class="fas fa-times-circle"></i> {{ __('Failed') }}</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">{{ $notification->total_opened }}</div>
                                    <div class="stat-label"><i class="fas fa-envelope-open"></i> {{ __('Opened') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Delivery Logs -->
        <div class="mt-6 animate-fadeInUp delay-300">
            <div class="main-card">
                <div class="card-header">
                    <h3 class="font-bold text-white flex items-center gap-2">
                        <i class="fas fa-history text-blue-400"></i>
                        {{ __('Delivery Logs') }}
                        <span class="text-xs text-gray-400 ml-2">({{ $notification->logs->count() }} entries)</span>
                    </h3>
                </div>
                <div class="card-body p-0">
                    @if($notification->logs->count() > 0)
                        <div class="logs-table">
                            <div class="overflow-x-auto">
                                <table class="min-w-full">
                                    <thead>
                                        <tr>
                                            <th><i class="fas fa-user"></i> {{ __('User') }}</th>
                                            <th><i class="fas fa-tag"></i> {{ __('Channel') }}</th>
                                            <th><i class="fas fa-envelope"></i> {{ __('Recipient') }}</th>
                                            <th><i class="fas fa-info-circle"></i> {{ __('Status') }}</th>
                                            <th><i class="fas fa-calendar-alt"></i> {{ __('Delivered At') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($notification->logs as $log)
                                        <tr class="animate-slideIn" style="animation-delay: {{ $loop->iteration * 0.02 }}s">
                                            <td>
                                                <div class="flex items-center gap-2">
                                                    <div class="user-avatar-sm">
                                                        {{ substr($log->user->name ?? 'U', 0, 2) }}
                                                    </div>
                                                    <span>{{ $log->user->name ?? 'N/A' }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="type-badge 
                                                    {{ $log->channel == 'email' ? 'type-email' : '' }}
                                                    {{ $log->channel == 'sms' ? 'type-sms' : '' }}
                                                    {{ $log->channel == 'push' ? 'type-push' : '' }}">
                                                    @if($log->channel == 'email') <i class="fas fa-envelope"></i>
                                                    @elseif($log->channel == 'sms') <i class="fas fa-sms"></i>
                                                    @else <i class="fas fa-bell"></i> @endif
                                                    {{ strtoupper($log->channel) }}
                                                </span>
                                            </td>
                                            <td class="font-mono text-xs">{{ $log->recipient }}</td>
                                            <td>
                                                <span class="log-status 
                                                    {{ $log->status == 'delivered' ? 'log-delivered' : '' }}
                                                    {{ $log->status == 'failed' ? 'log-failed' : '' }}
                                                    {{ $log->status == 'opened' ? 'log-opened' : '' }}">
                                                    @if($log->status == 'delivered') <i class="fas fa-check-circle"></i>
                                                    @elseif($log->status == 'failed') <i class="fas fa-times-circle"></i>
                                                    @else <i class="fas fa-envelope-open"></i> @endif
                                                    {{ ucfirst($log->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $log->delivered_at ? $log->delivered_at->format('d/m/Y H:i:s') : '-' }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-12 text-gray-400">
                            <i class="fas fa-inbox fa-3x mb-3 opacity-30"></i>
                            <p>{{ __('No delivery logs available.') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
    </div>
</x-admin-layout>