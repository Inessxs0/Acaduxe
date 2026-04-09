<x-admin-layout>
    <style>
        .survey-container {
            padding: 4px;
            max-width: 1600px;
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

        /* Filter Card */
        .filter-card {
            background: rgba(15, 25, 45, 0.5);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 20px;
            transition: all 0.3s ease;
            padding: 20px 24px;
            margin-bottom: 28px;
        }

        .filter-card:hover {
            border-color: rgba(139, 92, 246, 0.3);
        }

        /* Table Styles */
        .questions-table {
            background: rgba(15, 25, 45, 0.4);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 20px;
            overflow: hidden;
        }

        .questions-table thead tr {
            background: rgba(20, 30, 50, 0.6);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .questions-table th {
            padding: 14px 16px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255,255,255,0.6);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .questions-table td {
            padding: 14px 16px;
            color: rgba(255,255,255,0.85);
            border-bottom: 1px solid rgba(255,255,255,0.05);
            transition: all 0.2s ease;
        }

        .questions-table tbody tr {
            transition: all 0.2s ease;
            animation: slideIn 0.3s ease forwards;
            opacity: 0;
        }

        .questions-table tbody tr:hover {
            background: rgba(139, 92, 246, 0.08);
            transform: translateX(4px);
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

        /* Category Badges */
        .category-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 40px;
            font-size: 11px;
            font-weight: 600;
        }

        .category-personality {
            background: linear-gradient(135deg, rgba(139,92,246,0.2), rgba(139,92,246,0.05));
            color: #a78bfa;
            border: 1px solid rgba(139,92,246,0.3);
        }

        .category-interest {
            background: linear-gradient(135deg, rgba(245,158,11,0.2), rgba(245,158,11,0.05));
            color: #fbbf24;
            border: 1px solid rgba(245,158,11,0.3);
        }

        .category-cognitive {
            background: linear-gradient(135deg, rgba(16,185,129,0.2), rgba(16,185,129,0.05));
            color: #34d399;
            border: 1px solid rgba(16,185,129,0.3);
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

        /* Weight Input */
        .weight-input {
            width: 65px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            padding: 8px 8px;
            font-size: 13px;
            color: #fff;
            text-align: center;
        }

        .weight-input:focus {
            outline: none;
            border-color: #8b5cf6;
        }

        .weight-form {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .weight-save-btn {
            background: rgba(59,130,246,0.15);
            border: none;
            border-radius: 8px;
            padding: 8px 10px;
            color: #60a5fa;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .weight-save-btn:hover {
            background: rgba(59,130,246,0.3);
            transform: scale(1.05);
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
        .btn-export {
            background: linear-gradient(135deg, #10b981, #059669);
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

        .btn-export:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16,185,129,0.3);
        }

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

        /* Inputs & Selects */
        .filter-input, .filter-select {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 10px 16px;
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

        /* Alignements du tableau */
        .text-center {
            text-align: center;
        }

        .whitespace-nowrap {
            white-space: nowrap;
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>

    <div class="survey-container">
        
        <!-- Header -->
        <div class="flex flex-wrap justify-between items-center mb-8 animate-fadeInUp gap-4">
            <div class="page-header">
                <h2 class="text-2xl font-bold">{{ __('Survey Questions Management') }}</h2>
                <p class="text-gray-400 text-sm mt-1">{{ __('Manage personality and interest assessment questions') }}</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.survey.export') }}" class="btn-export">
                    <i class="fas fa-download"></i> {{ __('Export CSV') }}
                </a>
                <a href="{{ route('admin.survey.create') }}" class="btn-add">
                    <i class="fas fa-plus"></i> {{ __('Add Question') }}
                </a>
            </div>
        </div>
        
        <!-- Statistiques -->
        <div class="stats-grid">
            <div class="stat-card animate-fadeInLeft delay-100">
                <div class="stat-icon"><i class="fas fa-list-ul text-blue-400"></i></div>
                <div class="stat-number">{{ $stats['total'] }}</div>
                <div class="stat-label">{{ __('Total Questions') }}</div>
            </div>
            <div class="stat-card animate-fadeInLeft delay-200">
                <div class="stat-icon"><i class="fas fa-check-circle text-green-400"></i></div>
                <div class="stat-number">{{ $stats['active'] }}</div>
                <div class="stat-label">{{ __('Active Questions') }}</div>
            </div>
            <div class="stat-card animate-fadeInLeft delay-300">
                <div class="stat-icon"><i class="fas fa-ban text-red-400"></i></div>
                <div class="stat-number">{{ $stats['inactive'] }}</div>
                <div class="stat-label">{{ __('Inactive Questions') }}</div>
            </div>
            <div class="stat-card animate-fadeInLeft delay-400">
                <div class="stat-icon"><i class="fas fa-brain text-purple-400"></i></div>
                <div class="stat-number">{{ $stats['personality'] }}</div>
                <div class="stat-label">{{ __('Personality') }}</div>
            </div>
            <div class="stat-card animate-fadeInLeft delay-400">
                <div class="stat-icon"><i class="fas fa-chart-line text-orange-400"></i></div>
                <div class="stat-number">{{ $stats['interest'] }}</div>
                <div class="stat-label">{{ __('Interests') }}</div>
            </div>
        </div>
        
        <!-- Filtres -->
        <div class="filter-card animate-fadeInUp delay-100">
            <form method="GET" class="flex flex-wrap items-center gap-4">
                <div class="flex-1 min-w-[200px]">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="🔍 {{ __('Search by question...') }}"
                           class="filter-input w-full">
                </div>
                <div>
                    <select name="category" class="filter-select">
                        <option value="">{{ __('All categories') }}</option>
                        <option value="personality" {{ request('category') == 'personality' ? 'selected' : '' }}>{{ __('Personality') }}</option>
                        <option value="interest" {{ request('category') == 'interest' ? 'selected' : '' }}>{{ __('Interests') }}</option>
                        <option value="cognitive" {{ request('category') == 'cognitive' ? 'selected' : '' }}>{{ __('Cognitive') }}</option>
                    </select>
                </div>
                <div>
                    <select name="status" class="filter-select">
                        <option value="">{{ __('All status') }}</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>{{ __('Inactive') }}</option>
                    </select>
                </div>
                <button type="submit" class="btn-filter">
                    <i class="fas fa-filter"></i> {{ __('Filter') }}
                </button>
                <a href="{{ route('admin.survey.index') }}" class="btn-reset">
                    <i class="fas fa-undo-alt"></i> {{ __('Reset') }}
                </a>
            </form>
        </div>
        
        <!-- Tableau organisé -->
        <div class="questions-table">
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr>
                            <th style="width: 70px; text-align: center;">{{ __('Order') }}</th>
                            <th style="min-width: 350px;">{{ __('Question') }}</th>
                            <th style="width: 130px;">{{ __('Category') }}</th>
                            <th style="width: 100px; text-align: center;">{{ __('Weight') }}</th>
                            <th style="width: 110px; text-align: center;">{{ __('Status') }}</th>
                            <th style="width: 90px; text-align: center;">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($questions as $index => $question)
                        <tr style="animation-delay: {{ $index * 0.03 }}s">
                            <!-- Order -->
                            <td style="text-align: center;">
                                <div class="order-badge" style="margin: 0 auto;">{{ $question->order }}</div>
                            </td>
                            
                            <!-- Question -->
                            <td>
                                <div>
                                    <p style="font-weight: 500; color: white; margin-bottom: 4px;">{{ Str::limit($question->question, 100) }}</p>
                                    @if($question->question_fr)
                                        <p style="font-size: 11px; color: rgba(255,255,255,0.4); margin-top: 2px;">
                                            <i class="fas fa-language"></i> FR: {{ Str::limit($question->question_fr, 70) }}
                                        </p>
                                    @endif
                                    @if($question->question_ar)
                                        <p style="font-size: 11px; color: rgba(255,255,255,0.3); margin-top: 2px;">
                                            <i class="fas fa-language"></i> AR: {{ Str::limit($question->question_ar, 70) }}
                                        </p>
                                    @endif
                                </div>
                            </td>
                            
                            <!-- Category -->
                            <td>
                                <div>
                                    <span class="category-badge 
                                        {{ $question->category == 'personality' ? 'category-personality' : '' }}
                                        {{ $question->category == 'interest' ? 'category-interest' : '' }}
                                        {{ $question->category == 'cognitive' ? 'category-cognitive' : '' }}">
                                        <i class="fas 
                                            {{ $question->category == 'personality' ? 'fa-brain' : '' }}
                                            {{ $question->category == 'interest' ? 'fa-chart-line' : '' }}
                                            {{ $question->category == 'cognitive' ? 'fa-microchip' : '' }}"></i>
                                        {{ ucfirst($question->category) }}
                                    </span>
                                    @if($question->subcategory)
                                        <div style="font-size: 10px; color: rgba(255,255,255,0.4); margin-top: 5px;">
                                            <i class="fas fa-tag"></i> {{ $question->subcategory }}
                                        </div>
                                    @endif
                                </div>
                            </td>
                            
                            <!-- Weight -->
                            <td style="text-align: center;">
                                <form action="{{ route('admin.survey.update-weight', $question->id) }}" method="POST" class="weight-form" style="justify-content: center;">
                                    @csrf
                                    <input type="number" name="weight" value="{{ $question->weight }}" min="1" max="10" class="weight-input">
                                    <button type="submit" class="weight-save-btn" title="Save weight">
                                        <i class="fas fa-save"></i>
                                    </button>
                                </form>
                            </td>
                            
                            <!-- Status -->
                            <td style="text-align: center;">
                                <form action="{{ route('admin.survey.toggle', $question->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="status-badge {{ $question->is_active ? 'status-active' : 'status-inactive' }}">
                                        @if($question->is_active)
                                            <span class="pulse-dot"></span>
                                            <i class="fas fa-check-circle"></i> {{ __('Active') }}
                                        @else
                                            <i class="fas fa-ban"></i> {{ __('Inactive') }}
                                        @endif
                                    </button>
                                </form>
                            </td>
                            
                            <!-- Actions -->
                            <td style="text-align: center;">
                                <div style="display: flex; gap: 6px; justify-content: center;">
                                    <a href="{{ route('admin.survey.edit', $question->id) }}" class="action-btn action-edit" title="Edit">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    <form action="{{ route('admin.survey.destroy', $question->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this question?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn action-delete" title="Delete">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 60px 20px;">
                                <i class="fas fa-clipboard-list" style="font-size: 48px; opacity: 0.3; margin-bottom: 16px; display: block;"></i>
                                <p style="color: rgba(255,255,255,0.4);">{{ __('No questions found.') }}</p>
                                <a href="{{ route('admin.survey.create') }}" style="display: inline-flex; align-items: center; gap: 8px; margin-top: 16px; color: #a78bfa;">
                                    <i class="fas fa-plus"></i> {{ __('Add your first question') }}
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pagination-container">
                {{ $questions->links() }}
            </div>
        </div>
    </div>
</x-admin-layout>