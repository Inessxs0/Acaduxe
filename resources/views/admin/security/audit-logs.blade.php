<x-admin-layout>
    <style>
        .audit-container {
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

        /* Filter Card */
        .filter-card {
            background: rgba(15, 25, 45, 0.5);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 24px;
            transition: all 0.3s ease;
            margin-bottom: 28px;
            padding: 20px 24px;
        }

        .filter-card:hover {
            border-color: rgba(139, 92, 246, 0.3);
        }

        .filter-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 600;
            color: rgba(255,255,255,0.6);
            margin-bottom: 8px;
        }

        .filter-input, .filter-select {
            width: 100%;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 13px;
            color: #fff;
            transition: all 0.2s ease;
        }

        .filter-input:focus, .filter-select:focus {
            outline: none;
            border-color: #8b5cf6;
            box-shadow: 0 0 0 3px rgba(139,92,246,0.2);
        }

        .filter-select option {
            background: #1a1a2e;
            color: #fff;
        }

        .btn-filter {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            font-size: 13px;
            font-weight: 600;
            color: white;
            transition: all 0.2s ease;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-filter:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(59,130,246,0.3);
        }

        .btn-reset {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 10px 20px;
            font-size: 13px;
            font-weight: 600;
            color: rgba(255,255,255,0.7);
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-reset:hover {
            background: rgba(255,255,255,0.12);
            color: #fff;
        }

        /* Table Styles */
        .audit-table {
            background: rgba(15, 25, 45, 0.4);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 24px;
            overflow: hidden;
        }

        .audit-table .overflow-x-auto {
            width: 100%;
            overflow-x: auto;
        }

        .audit-table table {
            width: 100%;
            min-width: 900px;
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

        .audit-table tbody tr {
            transition: all 0.2s ease;
            animation: slideIn 0.3s ease forwards;
            opacity: 0;
        }

        .audit-table tbody tr:hover {
            background: rgba(139, 92, 246, 0.08);
        }

        /* Action Badges */
        .action-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 40px;
            font-size: 11px;
            font-weight: 600;
        }

        .action-create {
            background: rgba(16,185,129,0.15);
            color: #34d399;
            border: 1px solid rgba(16,185,129,0.3);
        }

        .action-update {
            background: rgba(59,130,246,0.15);
            color: #60a5fa;
            border: 1px solid rgba(59,130,246,0.3);
        }

        .action-delete {
            background: rgba(239,68,68,0.15);
            color: #f87171;
            border: 1px solid rgba(239,68,68,0.3);
        }

        .action-login {
            background: rgba(139,92,246,0.15);
            color: #a78bfa;
            border: 1px solid rgba(139,92,246,0.3);
        }

        .action-default {
            background: rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.7);
            border: 1px solid rgba(255,255,255,0.15);
        }

        /* Method Badges */
        .method-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 40px;
            font-size: 10px;
            font-weight: 600;
        }

        .method-get {
            background: rgba(100,116,139,0.2);
            color: #94a3b8;
        }

        .method-post {
            background: rgba(59,130,246,0.15);
            color: #60a5fa;
        }

        .method-put {
            background: rgba(245,158,11,0.15);
            color: #fbbf24;
        }

        .method-delete {
            background: rgba(239,68,68,0.15);
            color: #f87171;
        }

        /* View Link */
        .view-link {
            color: #a78bfa;
            font-size: 13px;
            text-decoration: none;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .view-link:hover {
            color: #c4b5fd;
            gap: 10px;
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

        /* Pagination */
        .pagination-container {
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,0.08);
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
        }
    </style>

    <div class="audit-container">
        
        <!-- Header -->
        <div class="flex flex-wrap justify-between items-center mb-6 animate-fadeInUp gap-4">
            <div class="page-header">
                <h2 class="text-2xl font-bold">{{ __('Audit Logs') }}</h2>
                <p class="text-gray-400 text-sm mt-1">{{ __('Track and monitor all administrator actions') }}</p>
            </div>
            <div class="text-sm text-gray-400">
                <i class="fas fa-chart-line"></i> {{ __('Total') }}: <span class="font-bold text-white">{{ $logs->total() }}</span>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card animate-fadeInLeft delay-100">
                <div class="stat-icon"><i class="fas fa-history text-blue-400"></i></div>
                <div class="stat-number">{{ $logs->total() }}</div>
                <div class="stat-label">{{ __('Total Logs') }}</div>
            </div>
            <div class="stat-card animate-fadeInLeft delay-200">
                <div class="stat-icon"><i class="fas fa-calendar-week text-green-400"></i></div>
                <div class="stat-number">{{ $logs->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count() }}</div>
                <div class="stat-label">{{ __('This Week') }}</div>
            </div>
            <div class="stat-card animate-fadeInRight delay-300">
                <div class="stat-icon"><i class="fas fa-chart-line text-purple-400"></i></div>
                <div class="stat-number">{{ $logs->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->count() }}</div>
                <div class="stat-label">{{ __('This Month') }}</div>
            </div>
            <div class="stat-card animate-fadeInRight delay-400">
                <div class="stat-icon"><i class="fas fa-users text-yellow-400"></i></div>
                <div class="stat-number">{{ $logs->groupBy('user_id')->count() }}</div>
                <div class="stat-label">{{ __('Active Users') }}</div>
            </div>
        </div>
        
        <!-- Filtres -->
        <div class="filter-card animate-fadeInUp delay-100">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <label class="filter-label"><i class="fas fa-tag"></i> {{ __('Action') }}</label>
                    <input type="text" name="action" value="{{ request('action') }}" 
                           placeholder="{{ __('Search action...') }}" class="filter-input">
                </div>
                <div>
                    <label class="filter-label"><i class="fas fa-user"></i> {{ __('User') }}</label>
                    <select name="user_id" class="filter-select">
                        <option value="">{{ __('All users') }}</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="filter-label"><i class="fas fa-calendar-alt"></i> {{ __('From Date') }}</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="filter-input">
                </div>
                <div>
                    <label class="filter-label"><i class="fas fa-calendar-alt"></i> {{ __('To Date') }}</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="filter-input">
                </div>
                <div class="flex gap-2 items-end">
                    <button type="submit" class="btn-filter">
                        <i class="fas fa-filter"></i> {{ __('Filter') }}
                    </button>
                    <a href="{{ route('admin.security.audit-logs') }}" class="btn-reset">
                        <i class="fas fa-undo-alt"></i> {{ __('Reset') }}
                    </a>
                </div>
            </form>
        </div>
        
        <!-- Tableau des logs -->
        <div class="audit-table animate-fadeInUp delay-200">
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr>
                            <th><i class="fas fa-calendar-alt"></i> {{ __('Date & Time') }}</th>
                            <th><i class="fas fa-user"></i> {{ __('User') }}</th>
                            <th><i class="fas fa-tag"></i> {{ __('Action') }}</th>
                            <th><i class="fas fa-code-branch"></i> {{ __('Method') }}</th>
                            <th><i class="fas fa-folder-open"></i> {{ __('Path') }}</th>
                            <th><i class="fas fa-network-wired"></i> {{ __('IP Address') }}</th>
                            <th><i class="fas fa-cogs"></i> {{ __('Actions') }}</th>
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
                                <div class="flex items-center gap-2">
                                    <div class="user-avatar">
                                        {{ substr($log->user->name ?? 'U', 0, 2) }}
                                    </div>
                                    <div>
                                        <div class="font-medium text-white">{{ $log->user->name ?? 'N/A' }}</div>
                                        <div class="text-xs text-gray-500">{{ $log->user->email ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="action-badge 
                                    {{ str_contains($log->action, 'CREATE') ? 'action-create' : '' }}
                                    {{ str_contains($log->action, 'UPDATE') ? 'action-update' : '' }}
                                    {{ str_contains($log->action, 'DELETE') ? 'action-delete' : '' }}
                                    {{ str_contains($log->action, 'LOGIN') ? 'action-login' : '' }}
                                    {{ !str_contains($log->action, 'CREATE') && !str_contains($log->action, 'UPDATE') && !str_contains($log->action, 'DELETE') && !str_contains($log->action, 'LOGIN') ? 'action-default' : '' }}">
                                    <i class="fas 
                                        {{ str_contains($log->action, 'CREATE') ? 'fa-plus-circle' : '' }}
                                        {{ str_contains($log->action, 'UPDATE') ? 'fa-edit' : '' }}
                                        {{ str_contains($log->action, 'DELETE') ? 'fa-trash-alt' : '' }}
                                        {{ str_contains($log->action, 'LOGIN') ? 'fa-sign-in-alt' : '' }}
                                        {{ !str_contains($log->action, 'CREATE') && !str_contains($log->action, 'UPDATE') && !str_contains($log->action, 'DELETE') && !str_contains($log->action, 'LOGIN') ? 'fa-history' : '' }}"></i>
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td>
                                <span class="method-badge 
                                    {{ $log->method == 'GET' ? 'method-get' : '' }}
                                    {{ $log->method == 'POST' ? 'method-post' : '' }}
                                    {{ $log->method == 'PUT' ? 'method-put' : '' }}
                                    {{ $log->method == 'DELETE' ? 'method-delete' : '' }}">
                                    {{ $log->method }}
                                </span>
                            </td>
                            <td class="font-mono text-xs">{{ Str::limit($log->path, 40) }}</td>
                            <td class="font-mono text-xs">{{ $log->ip_address }}</td>
                            <td>
                                <a href="{{ route('admin.security.audit-log.show', $log->id) }}" class="view-link">
                                    <i class="fas fa-eye"></i> {{ __('View') }}
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <p>{{ __('No audit logs found.') }}</p>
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