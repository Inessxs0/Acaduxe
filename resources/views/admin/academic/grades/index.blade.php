<x-admin-layout>
    <style>
        .grades-container {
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
        
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }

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
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: linear-gradient(135deg, rgba(207, 193, 255, 0.59), rgba(9, 0, 92, 0.629));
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
            font-size: 32px;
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

        /* Table Styles - PLEINE LARGEUR */
        .grades-table {
            background: rgba(15, 25, 45, 0.4);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 20px;
            overflow: hidden;
            width: 100%;
        }

        .grades-table .overflow-x-auto {
            width: 100%;
            overflow-x: auto;
        }

        .grades-table table {
            width: 100%;
            min-width: 800px;
        }

        .grades-table thead tr {
            background: rgba(20, 30, 50, 0.6);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .grades-table th {
            padding: 14px 16px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255,255,255,0.6);
            border-bottom: 1px solid rgba(255,255,255,0.08);
            text-align: left;
        }

        .grades-table td {
            padding: 14px 16px;
            color: rgba(255,255,255,0.85);
            border-bottom: 1px solid rgba(255,255,255,0.05);
            transition: all 0.2s ease;
        }

        .grades-table tbody tr {
            transition: all 0.2s ease;
            animation: slideIn 0.3s ease forwards;
            opacity: 0;
        }

        .grades-table tbody tr:hover {
            background: rgba(139, 92, 246, 0.08);
            transform: translateX(4px);
        }

        /* Centrer certaines colonnes */
        .grades-table th:nth-child(1),
        .grades-table td:nth-child(1) {
            text-align: center;
        }

        .grades-table th:nth-child(5),
        .grades-table td:nth-child(5) {
            text-align: center;
        }

        .grades-table th:nth-child(6),
        .grades-table td:nth-child(6) {
            text-align: center;
        }

        /* Order Badge */
        .order-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
            font-weight: 700;
            font-size: 14px;
            color: #a78bfa;
        }

        /* Status Badge */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 14px;
            border-radius: 40px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
        }

        .status-active {
            background: linear-gradient(135deg, rgba(16,185,129,0.2), rgba(16,185,129,0.05));
            color: #34d399;
            border: 1px solid rgba(16,185,129,0.3);
        }

        .status-inactive {
            background: linear-gradient(135deg, rgba(239,68,68,0.2), rgba(239,68,68,0.05));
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

    <div class="grades-container">
        
        <!-- Header -->
        <div class="flex flex-wrap justify-between items-center mb-8 animate-fadeInUp gap-4">
            <div class="page-header">
                <h2 class="text-2xl font-bold">{{ __('Grade Levels Management') }}</h2>
                <p class="text-gray-400 text-sm mt-1">{{ __('Manage academic grade levels for students') }}</p>
            </div>
            <a href="{{ route('admin.academic.grades.create') }}" class="btn-add">
                <i class="fas fa-plus"></i> {{ __('Add Grade Level') }}
            </a>
        </div>
        
        <!-- Statistiques -->
        <div class="stats-grid">
            <div class="stat-card animate-fadeInLeft delay-100">
                <div class="stat-icon"><i class="fas fa-layer-group text-blue-400"></i></div>
                <div class="stat-number">{{ $stats['total'] }}</div>
                <div class="stat-label">{{ __('Total Grades') }}</div>
            </div>
            <div class="stat-card animate-fadeInLeft delay-200">
                <div class="stat-icon"><i class="fas fa-check-circle text-green-400"></i></div>
                <div class="stat-number">{{ $stats['active'] }}</div>
                <div class="stat-label">{{ __('Active Grades') }}</div>
            </div>
        </div>
        
        <!-- Tableau - PLEINE LARGEUR -->
        <div class="grades-table">
            <div class="overflow-x-auto">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 80px;"><i class="fas fa-sort-numeric-down"></i> {{ __('Order') }}</th>
                            <th><i class="fas fa-flag-usa"></i> {{ __('Name (EN)') }}</th>
                            <th><i class="fas fa-flag"></i> {{ __('Name (AR)') }}</th>
                            <th><i class="fas fa-flag-fr"></i> {{ __('Name (FR)') }}</th>
                            <th style="width: 120px;"><i class="fas fa-toggle-on"></i> {{ __('Status') }}</th>
                            <th style="width: 100px;"><i class="fas fa-cogs"></i> {{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($grades as $index => $grade)
                        <tr style="animation-delay: {{ $index * 0.05 }}s">
                            <td>
                                <div class="order-badge" style="margin: 0 auto;">{{ $grade->order }}</div>
                            </td>
                            <td class="font-medium">{{ $grade->name }}</td>
                            <td>{{ $grade->name_ar ?? '-' }}</td>
                            <td>{{ $grade->name_fr ?? '-' }}</td>
                            <td>
                                <form action="{{ route('admin.academic.grades.toggle', $grade->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="status-badge {{ $grade->is_active ? 'status-active' : 'status-inactive' }}">
                                        @if($grade->is_active)
                                            <span class="pulse-dot"></span>
                                            <i class="fas fa-check-circle"></i> {{ __('Active') }}
                                        @else
                                            <i class="fas fa-ban"></i> {{ __('Inactive') }}
                                        @endif
                                    </button>
                                </form>
                            </td>
                            <td>
                                <div style="display: flex; gap: 6px; justify-content: center;">
                                    <a href="{{ route('admin.academic.grades.edit', $grade->id) }}" class="action-btn action-edit" title="{{ __('Edit') }}">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    <form action="{{ route('admin.academic.grades.destroy', $grade->id) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('Delete this grade level?') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn action-delete" title="{{ __('Delete') }}">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-12">
                                <i class="fas fa-layer-group fa-3x mb-3 opacity-30"></i>
                                <p class="text-gray-400">{{ __('No grade levels found.') }}</p>
                                <a href="{{ route('admin.academic.grades.create') }}" class="inline-flex items-center gap-2 mt-3 text-purple-400 hover:text-purple-300">
                                    <i class="fas fa-plus"></i> {{ __('Add your first grade level') }}
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pagination-container">
                {{ $grades->links() }}
            </div>
        </div>
    </div>
</x-admin-layout>


