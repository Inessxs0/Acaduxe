<x-admin-layout>
    <style>
        .analytics-container {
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

        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        .animate-fadeInUp { animation: fadeInUp 0.5s ease-out forwards; }
        .animate-fadeInLeft { animation: fadeInLeft 0.4s ease-out forwards; }
        .animate-fadeInRight { animation: fadeInRight 0.4s ease-out forwards; }
        .animate-scaleIn { animation: scaleIn 0.4s ease-out forwards; }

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

        .stat-sub {
            font-size: 11px;
            color: rgba(255,255,255,0.4);
            margin-top: 6px;
        }

        /* Chart Cards */
        .chart-card {
            background: rgba(15, 25, 45, 0.5);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .chart-card:hover {
            border-color: rgba(139, 92, 246, 0.3);
            transform: translateY(-2px);
        }

        .chart-header {
            padding: 16px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .chart-header i {
            font-size: 20px;
        }

        .chart-header h3 {
            font-size: 16px;
            font-weight: 600;
            color: #fff;
            margin: 0;
        }

        .chart-body {
            padding: 20px;
        }

        /* Paths Container */
        .paths-container {
            background: rgba(15, 25, 45, 0.5);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            overflow: hidden;
            margin-bottom: 28px;
        }

        .paths-header {
            padding: 16px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .paths-header i {
            font-size: 20px;
            color: #3b82f6;
        }

        .paths-header h3 {
            font-size: 16px;
            font-weight: 600;
            color: #fff;
            margin: 0;
        }

        .paths-body {
            padding: 20px;
        }

        .path-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(59,130,246,0.15);
            border: 1px solid rgba(59,130,246,0.3);
            border-radius: 40px;
            padding: 6px 14px;
            font-size: 12px;
            font-weight: 500;
            color: #60a5fa;
            transition: all 0.2s ease;
        }

        .path-badge:hover {
            background: rgba(59,130,246,0.25);
            transform: translateY(-2px);
        }

        /* Personality Section */
        .personality-card {
            background: rgba(15, 25, 45, 0.5);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .personality-card:hover {
            border-color: rgba(139, 92, 246, 0.3);
        }

        .personality-header {
            padding: 16px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .personality-header i {
            font-size: 20px;
        }

        .personality-header h3 {
            font-size: 16px;
            font-weight: 600;
            color: #fff;
            margin: 0;
        }

        .personality-body {
            padding: 20px;
        }

        .trait-item {
            margin-bottom: 16px;
        }

        .trait-header {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .trait-name {
            color: rgba(255,255,255,0.7);
            text-transform: capitalize;
        }

        .trait-score {
            color: #a78bfa;
            font-weight: 600;
        }

        .progress-bar {
            width: 100%;
            background: rgba(255,255,255,0.08);
            border-radius: 10px;
            height: 6px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 10px;
            transition: width 0.5s ease;
        }

        .progress-fill.purple {
            background: linear-gradient(90deg, #a78bfa, #8b5cf6);
        }

        .progress-fill.orange {
            background: linear-gradient(90deg, #fbbf24, #f59e0b);
        }

        /* Buttons */
        .btn-export-excel {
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

        .btn-export-excel:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16,185,129,0.3);
        }

        .btn-export-pdf {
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
            text-decoration: none;
        }

        .btn-export-pdf:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(239,68,68,0.3);
        }

        /* Grid layouts */
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 24px;
            margin-bottom: 28px;
        }

        .personality-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 24px;
            margin-bottom: 28px;
        }

        @media (max-width: 768px) {
            .charts-grid {
                grid-template-columns: 1fr;
            }
            .personality-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="analytics-container">
        
        <!-- Header -->
        <div class="flex flex-wrap justify-between items-center mb-8 animate-fadeInUp gap-4">
            <div class="page-header">
                <h2 class="text-2xl font-bold">{{ __('Analytics Dashboard') }}</h2>
                <p class="text-gray-400 text-sm mt-1">{{ __('Monitor platform performance and user insights') }}</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.analytics.export-excel') }}" class="btn-export-excel">
                    <i class="fas fa-file-excel"></i> {{ __('Export Excel') }}
                </a>
                <a href="{{ route('admin.analytics.export-pdf') }}" class="btn-export-pdf">
                    <i class="fas fa-file-pdf"></i> {{ __('Export PDF') }}
                </a>
            </div>
        </div>
        
        <!-- SECTION 1 : STATISTIQUES -->
        <div class="stats-grid">
            <div class="stat-card animate-fadeInLeft delay-100">
                <div class="stat-icon"><i class="fas fa-users text-blue-400"></i></div>
                <div class="stat-number">{{ $totalUsers }}</div>
                <div class="stat-label">{{ __('Total Users') }}</div>
                <div class="stat-sub"><i class="fas fa-graduation-cap"></i> {{ __('students') }}: {{ $totalStudents }}</div>
            </div>
            <div class="stat-card animate-fadeInLeft delay-200">
                <div class="stat-icon"><i class="fas fa-file-alt text-green-400"></i></div>
                <div class="stat-number">{{ $totalReports }}</div>
                <div class="stat-label">{{ __('Reports Generated') }}</div>
                <div class="stat-sub"><i class="fas fa-chart-line"></i> {{ __('Completion rate') }}: {{ $completionRate }}%</div>
            </div>
            <div class="stat-card animate-fadeInRight delay-300">
                <div class="stat-icon"><i class="fas fa-poll text-purple-400"></i></div>
                <div class="stat-number">{{ $totalSurveys }}</div>
                <div class="stat-label">{{ __('Surveys Completed') }}</div>
                <div class="stat-sub"><i class="fas fa-percent"></i> {{ __('Rate') }}: {{ $surveyCompletionRate }}%</div>
            </div>
            <div class="stat-card animate-fadeInRight delay-400">
                <div class="stat-icon"><i class="fas fa-chart-simple text-yellow-400"></i></div>
                <div class="stat-number">{{ $globalAverage }}/20</div>
                <div class="stat-label">{{ __('Average Grade') }}</div>
                <div class="stat-sub"><i class="fas fa-star"></i> {{ __('Overall performance') }}</div>
            </div>
        </div>
        
        <!-- SECTION 2 : GRAPHIQUES D'ÉVOLUTION -->
        <div class="charts-grid">
            <div class="chart-card animate-fadeInLeft delay-100">
                <div class="chart-header">
                    <i class="fas fa-chart-line text-blue-400"></i>
                    <h3>{{ __('Monthly Registrations') }}</h3>
                </div>
                <div class="chart-body">
                    <div style="height: 300px;">
                        {!! $registrationsChart->container() !!}
                    </div>
                </div>
            </div>
            <div class="chart-card animate-fadeInRight delay-200">
                <div class="chart-header">
                    <i class="fas fa-chart-bar text-green-400"></i>
                    <h3>{{ __('Monthly Reports Generated') }}</h3>
                </div>
                <div class="chart-body">
                    <div style="height: 300px;">
                        {!! $reportsChart->container() !!}
                    </div>
                </div>
            </div>
        </div>
        
        <!-- SECTION 3 : TOP MÉTIERS ET FAIBLESSES -->
        <div class="charts-grid">
            <div class="chart-card animate-fadeInLeft delay-300">
                <div class="chart-header">
                    <i class="fas fa-briefcase text-purple-400"></i>
                    <h3>{{ __('Most Recommended Careers') }}</h3>
                </div>
                <div class="chart-body">
                    <div style="height: 300px;">
                        {!! $topCareersChart->container() !!}
                    </div>
                </div>
            </div>
            <div class="chart-card animate-fadeInRight delay-400">
                <div class="chart-header">
                    <i class="fas fa-exclamation-triangle text-red-400"></i>
                    <h3>{{ __('Common Weaknesses') }}</h3>
                </div>
                <div class="chart-body">
                    <div style="height: 300px;">
                        {!! $weaknessesChart->container() !!}
                    </div>
                </div>
            </div>
        </div>
        
        <!-- SECTION 4 : PARCOURS RECOMMANDÉS -->
        <div class="paths-container animate-fadeInUp delay-100">
            <div class="paths-header">
                <i class="fas fa-road"></i>
                <h3>{{ __('Most Recommended Academic Paths') }}</h3>
            </div>
            <div class="paths-body">
                <div class="flex flex-wrap gap-2">
                    @foreach($topPaths as $path => $count)
                        <span class="path-badge">
                            <i class="fas fa-graduation-cap"></i>
                            {{ $path }} ({{ $count }})
                        </span>
                    @endforeach
                    @if(empty($topPaths))
                        <p class="text-gray-400 text-sm">{{ __('No path recommendations available') }}</p>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- SECTION 5 : PROFIL DE PERSONNALITÉ -->
        <div class="personality-grid">
            <div class="personality-card animate-fadeInLeft delay-200">
                <div class="personality-header">
                    <i class="fas fa-brain text-purple-400"></i>
                    <h3>{{ __('Big Five Personality Traits') }}</h3>
                </div>
                <div class="personality-body">
                    @foreach($personalityScores as $trait)
                        <div class="trait-item">
                            <div class="trait-header">
                                <span class="trait-name">{{ ucfirst($trait->subcategory) }}</span>
                                <span class="trait-score">{{ round($trait->average, 1) }}/5</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill purple" style="width: {{ ($trait->average / 5) * 100 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            
            <div class="personality-card animate-fadeInRight delay-200">
                <div class="personality-header">
                    <i class="fas fa-chart-line text-orange-400"></i>
                    <h3>{{ __('RIASEC Career Interests') }}</h3>
                </div>
                <div class="personality-body">
                    @foreach($riasecScores as $type)
                        <div class="trait-item">
                            <div class="trait-header">
                                <span class="trait-name">{{ ucfirst($type->subcategory) }}</span>
                                <span class="trait-score">{{ round($type->average, 1) }}/5</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill orange" style="width: {{ ($type->average / 5) * 100 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        
    </div>
    
    <!-- Scripts ChartJS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    {!! $registrationsChart->script() !!}
    {!! $reportsChart->script() !!}
    {!! $topCareersChart->script() !!}
    {!! $weaknessesChart->script() !!}
    
</x-admin-layout>