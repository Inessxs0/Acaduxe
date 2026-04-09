<x-admin-layout>
    <style>
        .users-container {
            padding: 4px;
            max-width: 1400px;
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
        
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-400 { animation-delay: 0.4s; }

        /* Stat Cards */
        .stat-card {
            background: linear-gradient(135deg, rgba(207, 193, 255, 0.59), rgba(9, 0, 92, 0.629));
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
            position: relative;
            overflow: hidden;
            padding: 20px 24px;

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
            width: 52px;
            height: 52px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            background: linear-gradient(135deg, rgba(255,255,255,0.12), rgba(255,255,255,0.03));
            border: 1px solid rgba(255,255,255,0.1);
            color: #a78bfa;
        }

        .stat-number {
            font-size: 38px;
            font-weight: 800;
            background: linear-gradient(135deg, #ffffff, #c4b5fd);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.2;
        }

        .stat-label {
            font-size: 14px;
            font-weight: 500;
            color: rgba(255,255,255,0.7);
            letter-spacing: 0.3px;
        }

        .stat-sub {
            font-size: 12px;
            color: rgba(255,255,255,0.4);
        }

        .stat-value-highlight {
            font-size: 13px;
            font-weight: 600;
            color: #34d399;
        }

        /* Filter Card */
        .filter-card {
            background: rgba(15, 25, 45, 0.5);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 20px;
            transition: all 0.3s ease;
            padding: 20px 24px;
        }

        .filter-card:hover {
            border-color: rgba(139, 92, 246, 0.3);
        }

        /* Table Styles */
        .users-table {
            background: rgba(15, 25, 45, 0.4);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 20px;
            overflow: hidden;
        }

        .users-table thead tr {
            background: rgba(20, 30, 50, 0.6);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .users-table th {
            padding: 16px 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255,255,255,0.6);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .users-table td {
            padding: 16px 20px;
            color: rgba(255,255,255,0.85);
            border-bottom: 1px solid rgba(255,255,255,0.05);
            transition: all 0.2s ease;
        }

        .users-table tbody tr {
            transition: all 0.2s ease;
            animation: slideIn 0.3s ease forwards;
            opacity: 0;
        }

        .users-table tbody tr:hover {
            background: rgba(139, 92, 246, 0.08);
            transform: translateX(4px);
        }

        /* Role Badges */
        .role-badge {
            padding: 6px 14px;
            border-radius: 40px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .role-admin {
            background: linear-gradient(135deg, rgba(139,92,246,0.2), rgba(139,92,246,0.05));
            color: #a78bfa;
            border: 1px solid rgba(139,92,246,0.3);
        }

        .role-student {
            background: linear-gradient(135deg, rgba(16,185,129,0.2), rgba(16,185,129,0.05));
            color: #34d399;
            border: 1px solid rgba(16,185,129,0.3);
        }

        /* Action Buttons */
        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 10px;
            transition: all 0.2s ease;
            font-size: 14px;
            text-decoration: none;
        }

        .action-view {
            background: rgba(59,130,246,0.15);
            color: #60a5fa;
        }
        .action-view:hover {
            background: rgba(59,130,246,0.3);
            transform: scale(1.05);
        }

        .action-edit {
            background: rgba(245,158,11,0.15);
            color: #fbbf24;
        }
        .action-edit:hover {
            background: rgba(245,158,11,0.3);
            transform: scale(1.05);
        }

        .action-ban {
            background: rgba(239,68,68,0.15);
            color: #f87171;
        }
        .action-ban:hover {
            background: rgba(239,68,68,0.3);
            transform: scale(1.05);
        }

        /* Inputs & Selects */
        .filter-input, .filter-select {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            color: #fff;
            transition: all 0.2s ease;
            min-width: 180px;
        }

        .filter-input:focus, .filter-select:focus {
            outline: none;
            border-color: #8b5cf6;
            box-shadow: 0 0 0 3px rgba(139,92,246,0.2);
        }

        .filter-input::placeholder {
            color: rgba(255,255,255,0.3);
        }

        .filter-select option {
            background: #1a1a2e;
            color: #fff;
        }

        /* Buttons */
        .btn-filter {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            border: none;
            border-radius: 12px;
            padding: 12px 24px;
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
            padding: 12px 24px;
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

        .btn-export {
            background: linear-gradient(135deg, #10b981, #059669);
            border: none;
            border-radius: 12px;
            padding: 12px 28px;
            font-size: 13px;
            font-weight: 600;
            color: white;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-export:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16,185,129,0.3);
        }

        /* Pagination */
        .pagination-container {
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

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

        /* Grid stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        /* Avatar */
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, rgba(59,130,246,0.2), rgba(139,92,246,0.2));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: 600;
            color: #a78bfa;
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="users-container">
        
        <!-- Header -->
        <div class="flex flex-wrap justify-between items-center mb-8 animate-fadeInUp gap-4">
            <div class="page-header">
                <h2 class="text-2xl font-bold">{{ __('User Management') }}</h2>
                <p class="text-gray-400 text-sm mt-1">{{ __('Manage and monitor all platform users') }}</p>
            </div>
            <a href="{{ route('admin.users.export') }}" class="btn-export">
                <i class="fas fa-download"></i> {{ __('Export CSV') }}
            </a>
        </div>
        
        <!-- Statistiques -->
        <div class="stats-grid">
            <!-- Total Users -->
            <div class="stat-card animate-fadeInLeft delay-100">
                <div class="flex items-center justify-between mb-4">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <div class="text-right">
                        <div class="stat-number">{{ $stats['total'] }}</div>
                        <div class="stat-label mt-1">{{ __('Total Users') }}</div>
                    </div>
                </div>
                <div class="flex items-center justify-between pt-3 border-t border-white/10">
                    <span class="stat-sub"><i class="fas fa-circle-check"></i> {{ __('Active accounts') }}</span>
                    <span class="stat-value-highlight flex items-center gap-1">
                        <span class="pulse-dot"></span> {{ $stats['verified'] }} {{ __('verified') }}
                    </span>
                </div>
            </div>

            <!-- Students -->
            <div class="stat-card animate-fadeInLeft delay-200">
                <div class="flex items-center justify-between mb-4">
                    <div class="stat-icon"><i class="fas fa-graduation-cap"></i></div>
                    <div class="text-right">
                        <div class="stat-number">{{ $stats['students'] }}</div>
                        <div class="stat-label mt-1">{{ __('Students') }}</div>
                    </div>
                </div>
                <div class="flex items-center justify-between pt-3 border-t border-white/10">
                    <span class="stat-sub"><i class="fas fa-chart-line"></i> {{ __('Main users') }}</span>
                    <span class="stat-value-highlight">{{ round(($stats['students'] / max($stats['total'],1)) * 100) }}% {{ __('of total') }}</span>
                </div>
            </div>

            <!-- Admins -->
            <div class="stat-card animate-fadeInLeft delay-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="stat-icon"><i class="fas fa-user-shield"></i></div>
                    <div class="text-right">
                        <div class="stat-number">{{ $stats['admins'] }}</div>
                        <div class="stat-label mt-1">{{ __('Administrators') }}</div>
                    </div>
                </div>
                <div class="flex items-center justify-between pt-3 border-t border-white/10">
                    <span class="stat-sub"><i class="fas fa-crown"></i> {{ __('Platform managers') }}</span>
                    <span class="stat-value-highlight">{{ $stats['admins'] }} {{ __('total') }}</span>
                </div>
            </div>

            <!-- Verified -->
            <div class="stat-card animate-fadeInLeft delay-400">
                <div class="flex items-center justify-between mb-4">
                    <div class="stat-icon"><i class="fas fa-envelope-circle-check"></i></div>
                    <div class="text-right">
                        <div class="stat-number">{{ $stats['verified'] }}</div>
                        <div class="stat-label mt-1">{{ __('Verified Users') }}</div>
                    </div>
                </div>
                <div class="flex items-center justify-between pt-3 border-t border-white/10">
                    <span class="stat-sub"><i class="fas fa-check-circle"></i> {{ __('Email verified') }}</span>
                    <span class="stat-value-highlight">{{ round(($stats['verified'] / max($stats['total'],1)) * 100) }}% {{ __('rate') }}</span>
                </div>
            </div>
        </div>
        
        <!-- Filtres -->
        <div class="filter-card mb-6 animate-fadeInUp delay-100">
            <form method="GET" class="flex flex-wrap items-center gap-4">
                <div class="flex-1 min-w-[220px]">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="🔍 {{ __('Search by name or email...') }}"
                           class="filter-input w-full">
                </div>
                <div>
                    <select name="role" class="filter-select">
                        <option value="">{{ __('All roles') }}</option>
                        <option value="student" {{ request('role') == 'student' ? 'selected' : '' }}>{{ __('Student') }}</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>{{ __('Admin') }}</option>
                    </select>
                </div>
                <div>
                    <select name="verified" class="filter-select">
                        <option value="">{{ __('All') }}</option>
                        <option value="verified" {{ request('verified') == 'verified' ? 'selected' : '' }}>{{ __('Verified') }}</option>
                        <option value="unverified" {{ request('verified') == 'unverified' ? 'selected' : '' }}>{{ __('Unverified') }}</option>
                    </select>
                </div>
                <button type="submit" class="btn-filter">
                    <i class="fas fa-filter"></i> {{ __('Apply Filters') }}
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn-reset">
                    <i class="fas fa-undo-alt"></i> {{ __('Reset') }}
                </a>
            </form>
        </div>
        
        <!-- Tableau des utilisateurs -->
        <div class="users-table">
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag"></i> {{ __('ID') }}</th>
                            <th><i class="fas fa-user"></i> {{ __('User') }}</th>
                            <th><i class="fas fa-envelope"></i> {{ __('Email') }}</th>
                            <th><i class="fas fa-tag"></i> {{ __('Role') }}</th>
                            <th><i class="fas fa-calendar-alt"></i> {{ __('Registered') }}</th>
                            <th><i class="fas fa-circle"></i> {{ __('Status') }}</th>
                            <th><i class="fas fa-cogs"></i> {{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $index => $user)
                        <tr style="animation-delay: {{ $index * 0.03 }}s">
                            <td class="font-mono text-sm">{{ $user->id }}</td>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="user-avatar">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-white">{{ $user->name }}</div>
                                        <div class="text-xs text-gray-400"><i class="fas fa-id-card"></i> ID: {{ $user->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="flex flex-col">
                                    <span class="text-sm">{{ $user->email }}</span>
                                    @if($user->email_verified_at)
                                        <span class="text-xs text-green-400 flex items-center gap-1 mt-0.5">
                                            <i class="fas fa-check-circle"></i> {{ __('Verified') }}
                                        </span>
                                    @else
                                        <span class="text-xs text-yellow-400 flex items-center gap-1 mt-0.5">
                                            <i class="fas fa-clock"></i> {{ __('Unverified') }}
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @foreach($user->roles as $role)
                                    <span class="role-badge {{ $role->name == 'admin' ? 'role-admin' : 'role-student' }}">
                                        @if($role->name == 'admin') <i class="fas fa-shield-alt"></i> @else <i class="fas fa-graduation-cap"></i> @endif
                                        {{ ucfirst($role->name) }}
                                    </span>
                                @endforeach
                            </td>
                            <td class="text-sm">
                                <div><i class="far fa-calendar-alt"></i> {{ $user->created_at->format('d/m/Y') }}</div>
                                <div class="text-xs text-gray-500"><i class="far fa-clock"></i> {{ $user->created_at->diffForHumans() }}</div>
                            </td>
                            <td>
                                <span class="inline-flex items-center gap-1.5 text-xs text-green-400">
                                    <i class="fas fa-circle" style="font-size: 8px;"></i>
                                    {{ __('Active') }}
                                </span>
                            </td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.users.show', $user->id) }}" class="action-btn action-view" title="{{ __('View') }}">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.users.edit', $user->id) }}" class="action-btn action-edit" title="{{ __('Edit') }}">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    @if($user->hasRole('student'))
                                        <form action="{{ route('admin.users.ban', $user->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="action-btn action-ban" title="{{ __('Ban') }}" onclick="return confirm('{{ __('Ban this user?') }}')">
                                                <i class="fas fa-ban"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-12">
                                <i class="fas fa-users-slash fa-3x mb-3 opacity-30"></i>
                                <p class="text-gray-400">{{ __('No users found') }}</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pagination-container">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</x-admin-layout>