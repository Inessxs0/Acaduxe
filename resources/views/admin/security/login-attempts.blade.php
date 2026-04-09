<x-admin-layout>
    <style>
        .login-attempts-container {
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

        /* Header Icon */
        .header-icon {
            width: 56px;
            height: 56px;
            border-radius: 18px;
            background: linear-gradient(135deg, rgba(239,68,68,0.2), rgba(245,158,11,0.2));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 16px;
        }

        .header-title {
            font-family: 'Syne', sans-serif;
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(135deg, #fff, #f87171);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
        }

        .header-subtitle {
            font-size: 13px;
            color: rgba(255,255,255,0.5);
            line-height: 1.5;
        }

        /* Stats Cards */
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
            border-radius: 20px;
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
            position: relative;
            overflow: hidden;
            padding: 16px;
        }

        .stat-card:hover {
            transform: translateY(-4px);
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

        /* Table Styles */
        .attempts-table {
            background: rgba(15, 25, 45, 0.4);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 20px;
            overflow: hidden;
        }

        .attempts-table .overflow-x-auto {
            width: 100%;
            overflow-x: auto;
        }

        .attempts-table table {
            width: 100%;
            min-width: 600px;
        }

        .attempts-table thead tr {
            background: rgba(20, 30, 50, 0.6);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .attempts-table th {
            padding: 14px 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255,255,255,0.6);
        }

        .attempts-table td {
            padding: 14px 20px;
            color: rgba(255,255,255,0.85);
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .attempts-table tbody tr {
            transition: all 0.2s ease;
            animation: slideIn 0.3s ease forwards;
            opacity: 0;
        }

        .attempts-table tbody tr:hover {
            background: rgba(139, 92, 246, 0.08);
        }

        /* IP Badge */
        .ip-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(0,0,0,0.3);
            border: 1px solid rgba(139,92,246,0.3);
            border-radius: 40px;
            padding: 5px 14px;
            font-family: monospace;
            font-size: 13px;
            font-weight: 500;
            color: #a78bfa;
        }

        /* Attempts Badge */
        .attempts-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 40px;
            font-size: 13px;
            font-weight: 600;
        }

        .attempts-low {
            background: rgba(16,185,129,0.15);
            color: #34d399;
        }

        .attempts-medium {
            background: rgba(245,158,11,0.15);
            color: #fbbf24;
        }

        .attempts-high {
            background: rgba(239,68,68,0.15);
            color: #f87171;
        }

        /* Status Badge */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 40px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-blocked {
            background: rgba(239,68,68,0.15);
            color: #f87171;
            border: 1px solid rgba(239,68,68,0.3);
        }

        .status-active {
            background: rgba(16,185,129,0.15);
            color: #34d399;
            border: 1px solid rgba(16,185,129,0.3);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state i {
            font-size: 48px;
            opacity: 0.3;
            margin-bottom: 16px;
        }

        .empty-state p {
            color: rgba(255,255,255,0.4);
            font-size: 14px;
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

    <div class="login-attempts-container">
        
        <!-- Back Button -->
        <a href="{{ route('admin.security.index') }}" class="back-link animate-fadeInUp">
            <i class="fas fa-arrow-left"></i> {{ __('Back to security') }}
        </a>
        
        <!-- Main Card -->
        <div class="main-card">
            <div class="card-header">
                <div class="header-icon">
                    <i class="fas fa-shield-alt text-red-400"></i>
                </div>
                <div class="header-title">{{ __('Failed Login Attempts') }}</div>
                <div class="header-subtitle">
                    {{ __('Monitor and track unauthorized access attempts to your platform') }}
                </div>
            </div>
            
            <div class="card-body">
                
                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card animate-fadeInLeft delay-100">
                        <div class="stat-icon"><i class="fas fa-network-wired text-blue-400"></i></div>
                        <div class="stat-number">{{ count($loginAttempts) }}</div>
                        <div class="stat-label">{{ __('Unique IPs') }}</div>
                    </div>
                    <div class="stat-card animate-fadeInLeft delay-200">
                        <div class="stat-icon"><i class="fas fa-chart-line text-yellow-400"></i></div>
                        <div class="stat-number">{{ collect($loginAttempts)->sum('count') }}</div>
                        <div class="stat-label">{{ __('Total Attempts') }}</div>
                    </div>
                    <div class="stat-card animate-fadeInRight delay-300">
                        <div class="stat-icon"><i class="fas fa-lock text-red-400"></i></div>
                        <div class="stat-number">{{ collect($loginAttempts)->filter(fn($d) => isset($d['locked_until']) && \Carbon\Carbon::parse($d['locked_until'])->isFuture())->count() }}</div>
                        <div class="stat-label">{{ __('Blocked IPs') }}</div>
                    </div>
                    <div class="stat-card animate-fadeInRight delay-400">
                        <div class="stat-icon"><i class="fas fa-chart-simple text-green-400"></i></div>
                        <div class="stat-number">{{ round(collect($loginAttempts)->avg('count'), 1) }}</div>
                        <div class="stat-label">{{ __('Avg Attempts/IP') }}</div>
                    </div>
                </div>
                
                <!-- Attempts Table -->
                <div class="attempts-table animate-fadeInUp delay-100">
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-network-wired"></i> {{ __('IP Address') }}</th>
                                    <th><i class="fas fa-chart-line"></i> {{ __('Attempts') }}</th>
                                    <th><i class="fas fa-clock"></i> {{ __('Last Attempt') }}</th>
                                    <th><i class="fas fa-info-circle"></i> {{ __('Status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($loginAttempts as $ip => $data)
                                <tr class="animate-slideIn" style="animation-delay: {{ $loop->iteration * 0.03 }}s">
                                    <td>
                                        <span class="ip-badge">
                                            <i class="fas fa-globe"></i> {{ $ip }}
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $attemptClass = $data['count'] <= 3 ? 'attempts-low' : ($data['count'] <= 8 ? 'attempts-medium' : 'attempts-high');
                                        @endphp
                                        <span class="attempts-badge {{ $attemptClass }}">
                                            <i class="fas fa-chart-simple"></i> {{ $data['count'] }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-calendar-alt text-gray-500 text-xs"></i>
                                            <span>{{ \Carbon\Carbon::parse($data['last_attempt'])->diffForHumans() }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        @if(isset($data['locked_until']) && \Carbon\Carbon::parse($data['locked_until'])->isFuture())
                                            <span class="status-badge status-blocked">
                                                <i class="fas fa-lock"></i> 
                                                {{ __('Blocked until') }} {{ \Carbon\Carbon::parse($data['locked_until'])->format('H:i:s') }}
                                            </span>
                                        @else
                                            <span class="status-badge status-active">
                                                <span class="pulse-dot"></span>
                                                <i class="fas fa-check-circle"></i> {{ __('Active') }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="empty-state">
                                        <i class="fas fa-shield-alt"></i>
                                        <p>{{ __('No failed login attempts recorded.') }}</p>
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