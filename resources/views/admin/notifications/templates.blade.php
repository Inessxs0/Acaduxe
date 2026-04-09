<x-admin-layout>
    <style>
        .templates-container {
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
        .templates-table {
            background: rgba(15, 25, 45, 0.4);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 20px;
            overflow: hidden;
        }

        .templates-table .overflow-x-auto {
            width: 100%;
            overflow-x: auto;
        }

        .templates-table table {
            width: 100%;
            min-width: 700px;
        }

        .templates-table thead tr {
            background: rgba(20, 30, 50, 0.6);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .templates-table th {
            padding: 14px 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255,255,255,0.6);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .templates-table td {
            padding: 14px 20px;
            color: rgba(255,255,255,0.85);
            border-bottom: 1px solid rgba(255,255,255,0.05);
            transition: all 0.2s ease;
        }

        .templates-table tbody tr {
            transition: all 0.2s ease;
            animation: slideIn 0.3s ease forwards;
            opacity: 0;
        }

        .templates-table tbody tr:hover {
            background: rgba(139, 92, 246, 0.08);
        }

        /* Type Badges */
        .type-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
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

        /* Status Badge */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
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

        /* Default Badge */
        .default-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 40px;
            font-size: 10px;
            font-weight: 600;
            background: rgba(245,158,11,0.15);
            color: #fbbf24;
            border: 1px solid rgba(245,158,11,0.3);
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

    <div class="templates-container">
        
        <!-- Header -->
        <div class="flex flex-wrap justify-between items-center mb-6 animate-fadeInUp gap-4">
            <div class="page-header">
                <h2 class="text-2xl font-bold">{{ __('Notification Templates') }}</h2>
                <p class="text-gray-400 text-sm mt-1">{{ __('Manage reusable notification templates') }}</p>
            </div>
            <a href="{{ route('admin.notifications.templates-create') }}" class="btn-add">
                <i class="fas fa-plus"></i> {{ __('Create Template') }}
            </a>
        </div>
        
        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card animate-fadeInLeft delay-100">
                <div class="stat-icon"><i class="fas fa-file-alt text-blue-400"></i></div>
                <div class="stat-number">{{ $templates->total() }}</div>
                <div class="stat-label">{{ __('Total Templates') }}</div>
            </div>
            <div class="stat-card animate-fadeInLeft delay-200">
                <div class="stat-icon"><i class="fas fa-check-circle text-green-400"></i></div>
                <div class="stat-number">{{ $templates->where('is_active', true)->count() }}</div>
                <div class="stat-label">{{ __('Active Templates') }}</div>
            </div>
            <div class="stat-card animate-fadeInRight delay-300">
                <div class="stat-icon"><i class="fas fa-star text-yellow-400"></i></div>
                <div class="stat-number">{{ $templates->where('is_default', true)->count() }}</div>
                <div class="stat-label">{{ __('Default Templates') }}</div>
            </div>
            <div class="stat-card animate-fadeInRight delay-400">
                <div class="stat-icon"><i class="fas fa-envelope text-purple-400"></i></div>
                <div class="stat-number">{{ $templates->where('type', 'email')->count() }}</div>
                <div class="stat-label">{{ __('Email Templates') }}</div>
            </div>
        </div>
        
        <!-- Templates Table -->
        <div class="templates-table animate-fadeInUp delay-100">
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr>
                            <th><i class="fas fa-tag"></i> {{ __('Name') }}</th>
                            <th><i class="fas fa-tag"></i> {{ __('Type') }}</th>
                            <th><i class="fas fa-heading"></i> {{ __('Subject') }}</th>
                            <th><i class="fas fa-star"></i> {{ __('Default') }}</th>
                            <th><i class="fas fa-toggle-on"></i> {{ __('Status') }}</th>
                            <th><i class="fas fa-cogs"></i> {{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($templates as $index => $template)
                        <tr style="animation-delay: {{ $index * 0.05 }}s">
                            <td>
                                <div class="font-medium text-white">{{ $template->name }}</div>
                                <div class="text-xs text-gray-500 mt-1">
                                    <i class="fas fa-hashtag"></i> ID: {{ $template->id }}
                                </div>
                            </td>
                            <td>
                                <span class="type-badge 
                                    {{ $template->type == 'email' ? 'type-email' : '' }}
                                    {{ $template->type == 'sms' ? 'type-sms' : '' }}
                                    {{ $template->type == 'push' ? 'type-push' : '' }}">
                                    @if($template->type == 'email') <i class="fas fa-envelope"></i>
                                    @elseif($template->type == 'sms') <i class="fas fa-sms"></i>
                                    @else <i class="fas fa-bell"></i> @endif
                                    {{ strtoupper($template->type) }}
                                </span>
                            </td>
                            <td>
                                @if($template->subject)
                                    <div>{{ Str::limit($template->subject, 40) }}</div>
                                @else
                                    <span class="text-gray-500">-</span>
                                @endif
                            </td>
                            <td>
                                @if($template->is_default)
                                    <span class="default-badge">
                                        <i class="fas fa-star"></i> {{ __('Default') }}
                                    </span>
                                @else
                                    <span class="text-gray-500">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="status-badge {{ $template->is_active ? 'status-active' : 'status-inactive' }}">
                                    @if($template->is_active)
                                        <span class="pulse-dot"></span>
                                        <i class="fas fa-check-circle"></i> {{ __('Active') }}
                                    @else
                                        <i class="fas fa-ban"></i> {{ __('Inactive') }}
                                    @endif
                                </span>
                            </td>
                            <td>
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.notifications.templates-edit', $template->id) }}" class="action-btn action-edit" title="{{ __('Edit') }}">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    <form action="{{ route('admin.notifications.templates-delete', $template->id) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('Delete this template?') }}')">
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
                                <i class="fas fa-file-alt fa-3x mb-3 opacity-30"></i>
                                <p class="text-gray-400">{{ __('No templates found.') }}</p>
                                <a href="{{ route('admin.notifications.templates-create') }}" class="inline-flex items-center gap-2 mt-3 text-purple-400 hover:text-purple-300">
                                    <i class="fas fa-plus"></i> {{ __('Create your first template') }}
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pagination-container">
                {{ $templates->links() }}
            </div>
        </div>
        
    </div>
</x-admin-layout>