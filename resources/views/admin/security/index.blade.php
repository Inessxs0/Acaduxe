<x-admin-layout>
    <style>
        .security-container {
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

        /* Stat Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: linear-gradient(135deg, rgb(208, 193, 255), rgba(41, 0, 118, 0.57));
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

        /* Feature Cards */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-bottom: 28px;
        }

        .feature-card {
            background: rgba(15, 25, 45, 0.5);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            border-color: rgba(139, 92, 246, 0.3);
            transform: translateY(-4px);
        }

        .feature-header {
            padding: 20px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            background: rgba(20, 30, 50, 0.4);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            background: linear-gradient(135deg, rgba(255,255,255,0.1), rgba(255,255,255,0.02));
            border: 1px solid rgba(255,255,255,0.1);
        }

        .feature-title {
            font-size: 16px;
            font-weight: 700;
            color: #fff;
        }

        .feature-body {
            padding: 20px 24px;
        }

        .feature-status {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
        }

        .status-active {
            color: #34d399;
        }

        .status-inactive {
            color: #f87171;
        }

        .feature-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #a78bfa;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .feature-link:hover {
            color: #c4b5fd;
            gap: 12px;
        }

        /* 2FA Form */
        .twofa-form {
            display: flex;
            gap: 10px;
            margin-top: 12px;
        }

        .twofa-input {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            padding: 8px 12px;
            font-size: 13px;
            color: #fff;
            width: 120px;
        }

        .twofa-input:focus {
            outline: none;
            border-color: #8b5cf6;
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            border: none;
            border-radius: 10px;
            padding: 8px 16px;
            font-size: 12px;
            font-weight: 600;
            color: white;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-danger:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(239,68,68,0.3);
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            border: none;
            border-radius: 10px;
            padding: 8px 16px;
            font-size: 12px;
            font-weight: 600;
            color: white;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(59,130,246,0.3);
        }

        /* Audit Logs Table */
        .audit-table {
            background: rgba(15, 25, 45, 0.4);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 20px;
            overflow: hidden;
        }

        .audit-table .overflow-x-auto {
            width: 100%;
            overflow-x: auto;
        }

        .audit-table table {
            width: 100%;
            min-width: 600px;
        }

        .audit-table thead tr {
            background: rgba(20, 30, 50, 0.6);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .audit-table th {
            padding: 14px 16px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255,255,255,0.6);
        }

        .audit-table td {
            padding: 14px 16px;
            color: rgba(255,255,255,0.85);
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .audit-table tbody tr:hover {
            background: rgba(139, 92, 246, 0.08);
        }

        /* Action Badge */
        .action-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 40px;
            font-size: 11px;
            font-weight: 500;
            background: rgba(139,92,246,0.15);
            color: #a78bfa;
        }

        /* Section Card */
        .section-card {
            background: rgba(15, 25, 45, 0.5);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            overflow: hidden;
            margin-bottom: 28px;
        }

        .section-header {
            padding: 16px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .section-header h3 {
            font-size: 16px;
            font-weight: 700;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-body {
            padding: 20px 24px;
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

    <div class="security-container">
        
        <!-- Header -->
        <div class="page-header animate-fadeInUp">
            <h2 class="text-2xl font-bold">{{ __('Security Dashboard') }}</h2>
            <p class="text-gray-400 text-sm mt-1">{{ __('Monitor and manage platform security settings') }}</p>
        </div>
        
        <!-- Statistiques -->
        <div class="stats-grid">
            <div class="stat-card animate-fadeInLeft delay-100">
                <div class="stat-icon"><i class="fas fa-user-shield text-blue-400"></i></div>
                <div class="stat-number">{{ $stats['total_admins'] }}</div>
                <div class="stat-label">{{ __('Administrators') }}</div>
            </div>
            <div class="stat-card animate-fadeInLeft delay-200">
                <div class="stat-icon"><i class="fas fa-mobile-alt text-green-400"></i></div>
                <div class="stat-number">{{ $stats['two_factor_enabled'] }}</div>
                <div class="stat-label">{{ __('2FA Enabled') }}</div>
            </div>
            <div class="stat-card animate-fadeInRight delay-300">
                <div class="stat-icon"><i class="fas fa-history text-purple-400"></i></div>
                <div class="stat-number">{{ number_format($stats['total_audit_logs']) }}</div>
                <div class="stat-label">{{ __('Audit Logs') }}</div>
            </div>
            <div class="stat-card animate-fadeInRight delay-400">
                <div class="stat-icon"><i class="fas fa-chart-line text-yellow-400"></i></div>
                <div class="stat-number">{{ $stats['recent_audit_logs'] }}</div>
                <div class="stat-label">{{ __('Recent Activity') }}</div>
            </div>
        </div>
        
        <!-- Feature Cards -->
        <div class="features-grid">
            
            <!-- 2FA Card -->
            <div class="feature-card animate-fadeInLeft delay-100">
                <div class="feature-header">
                    <div class="feature-icon"><i class="fas fa-mobile-alt text-purple-400"></i></div>
                    <div class="feature-title">{{ __('Two-Factor Authentication') }}</div>
                </div>
                <div class="feature-body">
                    <div class="feature-status">
                        @if(auth()->user()->two_factor_enabled)
                            <span class="status-active"><i class="fas fa-check-circle"></i> {{ __('2FA Enabled') }}</span>
                        @else
                            <span class="status-inactive"><i class="fas fa-exclamation-triangle"></i> {{ __('2FA Not Enabled') }}</span>
                        @endif
                    </div>
                    @if(auth()->user()->two_factor_enabled)
                        <form method="POST" action="{{ route('admin.2fa.disable') }}" class="twofa-form">
                            @csrf
                            <input type="text" name="code" placeholder="{{ __('Enter 2FA code') }}" class="twofa-input" required>
                            <button type="submit" class="btn-danger"><i class="fas fa-lock-open"></i> {{ __('Disable') }}</button>
                        </form>
                    @else
                        <a href="{{ route('admin.security.2fa.setup') }}" class="btn-primary">
                            <i class="fas fa-shield-alt"></i> {{ __('Enable 2FA') }}
                        </a>
                    @endif
                </div>
            </div>

            <!-- IP Allowlist Card -->
            <div class="feature-card animate-fadeInUp delay-200">
                <div class="feature-header">
                    <div class="feature-icon"><i class="fas fa-globe text-green-400"></i></div>
                    <div class="feature-title">{{ __('IP Allowlist') }}</div>
                </div>
                <div class="feature-body">
                    <p class="text-gray-400 text-sm mb-3">{{ __('Restrict admin access to specific IP addresses') }}</p>
                    <a href="{{ route('admin.security.ip-allowlist') }}" class="feature-link">
                        {{ __('Manage IP addresses') }} <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Roles & Permissions Card -->
            <div class="feature-card animate-fadeInRight delay-300">
                <div class="feature-header">
                    <div class="feature-icon"><i class="fas fa-users text-yellow-400"></i></div>
                    <div class="feature-title">{{ __('Roles & Permissions') }}</div>
                </div>
                <div class="feature-body">
                    <p class="text-gray-400 text-sm mb-3">{{ __('Manage user roles and access permissions') }}</p>
                    <a href="{{ route('admin.security.roles') }}" class="feature-link">
                        {{ __('Manage roles') }} <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Session Settings Card -->
            <div class="feature-card animate-fadeInUp delay-400">
                <div class="feature-header">
                    <div class="feature-icon"><i class="fas fa-clock text-blue-400"></i></div>
                    <div class="feature-title">{{ __('Session Settings') }}</div>
                </div>
                <div class="feature-body">
                    <p class="text-gray-400 text-sm mb-3">{{ __('Configure session timeout and security') }}</p>
                    <a href="{{ route('admin.security.session') }}" class="feature-link">
                        {{ __('Configure session') }} <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Audit Logs Section -->
        <div class="section-card animate-fadeInUp delay-200">
            <div class="section-header">
                <h3>
                    <i class="fas fa-history text-blue-400"></i>
                    {{ __('Recent Audit Logs') }}
                </h3>
                <a href="{{ route('admin.security.audit-logs') }}" class="feature-link">
                    {{ __('View all logs') }} <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <div class="section-body p-0">
                <div class="audit-table">
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-calendar-alt"></i> {{ __('Date') }}</th>
                                    <th><i class="fas fa-user"></i> {{ __('User') }}</th>
                                    <th><i class="fas fa-tag"></i> {{ __('Action') }}</th>
                                    <th><i class="fas fa-network-wired"></i> {{ __('IP Address') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentLogs as $log)
                                <tr class="animate-slideIn" style="animation-delay: {{ $loop->iteration * 0.03 }}s">
                                    <td>
                                        <div class="text-sm">
                                            <div>{{ $log->created_at->format('d/m/Y') }}</div>
                                            <div class="text-xs text-gray-500">{{ $log->created_at->format('H:i:s') }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-2">
                                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500/20 to-purple-500/20 flex items-center justify-center text-xs font-semibold text-white">
                                                {{ substr($log->user->name ?? 'U', 0, 2) }}
                                            </div>
                                            <span>{{ $log->user->name ?? 'N/A' }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="action-badge">
                                            <i class="fas fa-history"></i> {{ $log->action }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="font-mono text-xs">{{ $log->ip_address }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-8 text-gray-400">
                                        <i class="fas fa-inbox fa-3x mb-3 opacity-30"></i>
                                        <p>{{ __('No audit logs found.') }}</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</x-admin-layout>