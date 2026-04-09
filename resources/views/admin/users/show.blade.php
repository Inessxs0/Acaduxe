<x-admin-layout>
    <style>
        .user-details-container {
            max-width: 1200px;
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

        .animate-fadeInUp {
            animation: fadeInUp 0.4s ease-out forwards;
        }

        .animate-fadeInLeft {
            animation: fadeInLeft 0.4s ease-out forwards;
        }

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
        .details-card {
            background: rgba(15, 25, 45, 0.5);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            overflow: hidden;
            animation: fadeInUp 0.5s ease-out;
        }

        .card-header {
            padding: 24px 28px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            background: rgba(20, 30, 50, 0.4);
        }

        .card-body {
            padding: 28px;
        }

        /* Section Styles */
        .section-title {
            font-family: 'Syne', sans-serif;
            font-size: 18px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .section-title i {
            color: #a78bfa;
            font-size: 20px;
        }

        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 16px;
            margin-bottom: 32px;
        }

        .info-item {
            background: rgba(255,255,255,0.03);
            border-radius: 16px;
            padding: 16px 20px;
            transition: all 0.2s ease;
        }

        .info-item:hover {
            background: rgba(255,255,255,0.06);
            transform: translateX(5px);
        }

        .info-label {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255,255,255,0.5);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-value {
            font-size: 16px;
            font-weight: 600;
            color: #fff;
        }

        /* Role Badge */
        .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 40px;
            font-size: 12px;
            font-weight: 600;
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

        /* Table Styles */
        .grades-table {
            width: 100%;
            background: rgba(255,255,255,0.02);
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 32px;
        }

        .grades-table th {
            text-align: left;
            padding: 14px 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            color: rgba(255,255,255,0.5);
            background: rgba(255,255,255,0.03);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .grades-table td {
            padding: 12px 20px;
            color: rgba(255,255,255,0.8);
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .grades-table tr:hover td {
            background: rgba(139,92,246,0.05);
        }

        /* Report Card */
        .report-card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            padding: 16px 20px;
            margin-bottom: 12px;
            transition: all 0.2s ease;
        }

        .report-card:hover {
            background: rgba(255,255,255,0.06);
            border-color: rgba(139,92,246,0.3);
            transform: translateX(5px);
        }

        .report-title {
            font-size: 15px;
            font-weight: 600;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .report-date {
            font-size: 12px;
            color: rgba(255,255,255,0.4);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 40px;
            font-size: 11px;
            font-weight: 600;
        }

        .status-completed {
            background: rgba(16,185,129,0.15);
            color: #34d399;
            border: 1px solid rgba(16,185,129,0.25);
        }

        .status-pending {
            background: rgba(245,158,11,0.15);
            color: #fbbf24;
            border: 1px solid rgba(245,158,11,0.25);
        }

        /* Buttons */
        .btn-edit {
            background: linear-gradient(135deg, #f59e0b, #d97706);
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

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(245,158,11,0.3);
        }

        .btn-ban {
            background: linear-gradient(135deg, #ef4444, #dc2626);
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
            cursor: pointer;
        }

        .btn-ban:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(239,68,68,0.3);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px;
            background: rgba(255,255,255,0.02);
            border-radius: 16px;
            color: rgba(255,255,255,0.4);
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 16px;
            opacity: 0.3;
        }

        /* Pulse dot */
        .pulse-dot {
            width: 8px;
            height: 8px;
            background-color: #10b981;
            border-radius: 50%;
            display: inline-block;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.2); opacity: 0.7; }
        }
    </style>

    <div class="user-details-container">
        
        <!-- Back Button -->
        <a href="{{ route('admin.users.index') }}" class="back-link">
            <i class="fas fa-arrow-left"></i> {{ __('Back to users') }}
        </a>
        
        <!-- Main Card -->
        <div class="details-card">
            <div class="card-header">
                <div class="flex flex-wrap justify-between items-center gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-blue-500/20 to-purple-500/20 flex items-center justify-center">
                            <i class="fas fa-user-circle text-3xl text-purple-400"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-white">{{ __('User Details') }}</h2>
                            <p class="text-gray-400 text-sm mt-1">{{ $user->name }}</p>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn-edit">
                            <i class="fas fa-pencil-alt"></i> {{ __('Edit') }}
                        </a>
                        @if($user->hasRole('student'))
                            <form action="{{ route('admin.users.ban', $user->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="btn-ban" onclick="return confirm('{{ __('Ban this user?') }}')">
                                    <i class="fas fa-ban"></i> {{ __('Ban') }}
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                
                <!-- Account Information Section -->
                <div class="section-title animate-fadeInLeft">
                    <i class="fas fa-id-card"></i>
                    <span>{{ __('Account Information') }}</span>
                </div>
                <div class="info-grid animate-fadeInLeft" style="animation-delay: 0.05s">
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-user"></i> {{ __('Name') }}</div>
                        <div class="info-value">{{ $user->name }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-envelope"></i> {{ __('Email') }}</div>
                        <div class="info-value">{{ $user->email }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-tag"></i> {{ __('Role') }}</div>
                        <div class="info-value">
                            @foreach($user->roles as $role)
                                <span class="role-badge {{ $role->name == 'admin' ? 'role-admin' : 'role-student' }}">
                                    @if($role->name == 'admin') <i class="fas fa-shield-alt"></i> @else <i class="fas fa-graduation-cap"></i> @endif
                                    {{ ucfirst($role->name) }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-calendar-alt"></i> {{ __('Registered') }}</div>
                        <div class="info-value">{{ $user->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-check-circle"></i> {{ __('Email Status') }}</div>
                        <div class="info-value">
                            @if($user->email_verified_at)
                                <span class="text-green-400"><i class="fas fa-check-circle"></i> {{ __('Verified') }}</span>
                            @else
                                <span class="text-yellow-400"><i class="fas fa-clock"></i> {{ __('Unverified') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-chart-line"></i> {{ __('Last Activity') }}</div>
                        <div class="info-value">{{ $user->updated_at->diffForHumans() }}</div>
                    </div>
                </div>
                
                <!-- Student Profile Section -->
                @if($user->studentProfile)
                <div class="section-title animate-fadeInLeft" style="animation-delay: 0.1s">
                    <i class="fas fa-user-graduate"></i>
                    <span>{{ __('Student Profile') }}</span>
                </div>
                <div class="info-grid animate-fadeInLeft" style="animation-delay: 0.15s">
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-signature"></i> {{ __('Full Name') }}</div>
                        <div class="info-value">{{ $user->studentProfile->full_name ?? '-' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-venus-mars"></i> {{ __('Gender') }}</div>
                        <div class="info-value">{{ ($user->studentProfile->gender ?? '') == 'male' ? 'Homme' : 'Femme' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-school"></i> {{ __('School Type') }}</div>
                        <div class="info-value">{{ ($user->studentProfile->school_type ?? '') == 'public' ? 'Public' : 'Privé' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-city"></i> {{ __('City') }}</div>
                        <div class="info-value">{{ $user->studentProfile->city ?? '-' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-phone"></i> {{ __('Phone') }}</div>
                        <div class="info-value">{{ $user->studentProfile->phone ?? '-' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-calendar-day"></i> {{ __('Birth Date') }}</div>
                        <div class="info-value">{{ $user->studentProfile->birth_date ? \Carbon\Carbon::parse($user->studentProfile->birth_date)->format('d/m/Y') : '-' }}</div>
                    </div>
                </div>
                @endif
                
                <!-- Grades Section -->
                @if($grades->count() > 0)
                <div class="section-title animate-fadeInLeft" style="animation-delay: 0.2s">
                    <i class="fas fa-chart-simple"></i>
                    <span>{{ __('Grades') }}</span>
                </div>
                <div class="animate-fadeInLeft" style="animation-delay: 0.25s">
                    <table class="grades-table">
                        <thead>
                            <tr>
                                <th><i class="fas fa-book"></i> {{ __('Subject') }}</th>
                                <th><i class="fas fa-star"></i> {{ __('Score') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($grades as $grade)
                            <tr>
                                <td>{{ $grade->subject->name ?? 'N/A' }}</td>
                                <td>
                                    <span class="inline-flex items-center gap-2">
                                        <span class="pulse-dot" style="background-color: {{ $grade->score >= 15 ? '#10b981' : ($grade->score >= 10 ? '#fbbf24' : '#ef4444') }};"></span>
                                        {{ $grade->score }}/20
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                     </table>
                </div>
                @endif
                
                <!-- Reports Section -->
                @if($reports->count() > 0)
                <div class="section-title animate-fadeInLeft" style="animation-delay: 0.3s">
                    <i class="fas fa-file-alt"></i>
                    <span>{{ __('Reports') }} <span class="text-sm text-gray-400 ml-2">({{ $reports->count() }} total)</span></span>
                </div>
                <div class="animate-fadeInLeft" style="animation-delay: 0.35s">
                    @foreach($reports as $report)
                    <div class="report-card">
                        <div class="flex flex-wrap justify-between items-center gap-3">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-file-pdf text-purple-400 text-xl"></i>
                                <div>
                                    <div class="report-title">{{ $report->title ?? 'Orientation Report' }}</div>
                                    <div class="report-date mt-1">
                                        <i class="far fa-calendar-alt mr-1"></i> {{ $report->created_at->format('d/m/Y') }}
                                        <span class="mx-2">•</span>
                                        <i class="far fa-clock mr-1"></i> {{ $report->created_at->format('H:i') }}
                                    </div>
                                </div>
                            </div>
                            <div>
                                <span class="status-badge {{ $report->status == 'completed' ? 'status-completed' : 'status-pending' }}">
                                    <span class="pulse-dot" style="background-color: {{ $report->status == 'completed' ? '#10b981' : '#fbbf24' }};"></span>
                                    {{ ucfirst($report->status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
                
                <!-- Empty States -->
                @if($grades->count() == 0 && $reports->count() == 0 && !$user->studentProfile)
                <div class="empty-state">
                    <i class="fas fa-folder-open"></i>
                    <p>{{ __('No additional information available for this user.') }}</p>
                </div>
                @endif
                
            </div>
        </div>
    </div>
</x-admin-layout>