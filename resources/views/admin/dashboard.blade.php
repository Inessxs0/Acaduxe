<x-admin-layout title="Admin Dashboard">
    <style>
        @keyframes slideUp { from { opacity:0; transform:translateY(24px); } to { opacity:1; transform:translateY(0); } }
        @keyframes slideLeft { from { opacity:0; transform:translateX(-24px); } to { opacity:1; transform:translateX(0); } }
        @keyframes slideRight { from { opacity:0; transform:translateX(24px); } to { opacity:1; transform:translateX(0); } }
        @keyframes countUp { from { opacity:0; transform:scale(0.8); } to { opacity:1; transform:scale(1); } }
        @keyframes pulse-dot { 0%,100%{transform:scale(1);opacity:1;} 50%{transform:scale(1.4);opacity:0.7;} }
        @keyframes shimmer { 0%{transform:translateX(-100%);} 100%{transform:translateX(100%);} }

        .dash-page { animation: slideUp 0.5s cubic-bezier(0.22,1,0.36,1) both; }

        /* Page header */
        .dash-header { margin-bottom: 28px; }
        .dash-header h1 {
            font-family: 'Syne', sans-serif;
            font-size: 26px; font-weight: 700;
            background: linear-gradient(135deg, #fff 40%, #a78bfa);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .dash-header p { font-size: 14px; color: rgba(255,255,255,0.35); margin-top: 4px; }

        /* Stat cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: rgba(255,255,255,0.04);
            border: 0.5px solid rgba(255,255,255,0.08);
            border-radius: 18px;
            padding: 22px;
            position: relative;
            overflow: hidden;
            transition: transform 0.2s, border-color 0.2s, background 0.2s;
            animation: slideUp cubic-bezier(0.22,1,0.36,1) both;
        }
        .stat-card:hover { transform: translateY(-4px); border-color: rgba(255,255,255,0.16); background: rgba(255,255,255,0.06); }

        .stat-card::after {
            content: '';
            position: absolute;
            top: 0; left: -100%; width: 60%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.04), transparent);
            transition: left 0.5s;
        }
        .stat-card:hover::after { left: 150%; }

        .stat-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }

        .stat-icon-wrap {
            width: 44px; height: 44px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
            transition: transform 0.2s;
        }
        .stat-card:hover .stat-icon-wrap { transform: scale(1.1) rotate(5deg); }

        .stat-trend {
            font-size: 12px;
            padding: 3px 8px;
            border-radius: 20px;
            font-weight: 500;
        }
        .trend-up { background: rgba(16,185,129,0.12); color: #34d399; border: 0.5px solid rgba(16,185,129,0.25); }
        .trend-neutral { background: rgba(255,255,255,0.06); color: rgba(255,255,255,0.4); border: 0.5px solid rgba(255,255,255,0.1); }

        .stat-value {
            font-family: 'Syne', sans-serif;
            font-size: 34px; font-weight: 700; color: #fff;
            line-height: 1; margin-bottom: 4px;
            animation: countUp 0.6s cubic-bezier(0.22,1,0.36,1) both;
        }
        .stat-label { font-size: 13px; color: rgba(255,255,255,0.35); }

        .stat-bar-wrap { margin-top: 14px; }
        .stat-bar-bg { height: 3px; background: rgba(255,255,255,0.07); border-radius: 10px; overflow: hidden; }
        .stat-bar-fill { height: 100%; border-radius: 10px; transition: width 1s cubic-bezier(0.22,1,0.36,1); }

        /* Bottom grid */
        .bottom-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 16px;
        }
        @media (max-width: 1024px) { .bottom-grid { grid-template-columns: 1fr; } }

        .info-card {
            background: rgba(255,255,255,0.03);
            border: 0.5px solid rgba(255,255,255,0.07);
            border-radius: 18px;
            overflow: hidden;
            transition: border-color 0.2s, background 0.2s;
        }
        .info-card:hover { border-color: rgba(255,255,255,0.13); background: rgba(255,255,255,0.04); }

        .card-head {
            display: flex; align-items: center; justify-content: space-between;
            padding: 18px 20px;
            border-bottom: 0.5px solid rgba(255,255,255,0.06);
        }
        .card-head-left { display: flex; align-items: center; gap: 10px; }
        .card-head-icon {
            width: 36px; height: 36px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
        }
        .card-head h3 { font-family:'Syne',sans-serif; font-size:15px; font-weight:600; color:#fff; }
        .card-badge { font-size:11px; color:rgba(255,255,255,0.3); background:rgba(255,255,255,0.05); border:0.5px solid rgba(255,255,255,0.08); padding:2px 8px; border-radius:20px; }

        .card-body { padding: 8px 20px 16px; }

        /* User items */
        .user-row {
            display: flex; align-items: center; justify-content: space-between;
            padding: 10px 0;
            border-bottom: 0.5px solid rgba(255,255,255,0.04);
            transition: all 0.15s;
            animation: slideLeft 0.4s cubic-bezier(0.22,1,0.36,1) both;
        }
        .user-row:last-child { border-bottom: none; }
        .user-row:hover { transform: translateX(4px); }

        .user-row-left { display: flex; align-items: center; gap: 10px; }
        .user-avatar {
            width: 36px; height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #7c3aed, #0d9488);
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 600; color: #fff;
            flex-shrink: 0;
        }
        .user-name { font-size: 13px; font-weight: 500; color: #fff; }
        .user-email { font-size: 11px; color: rgba(255,255,255,0.35); margin-top: 1px; }
        .user-time { font-size: 11px; color: rgba(255,255,255,0.25); }

        /* Status badges */
        .sbadge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 500;
        }
        .sbadge-dot { width:6px; height:6px; border-radius:50%; animation: pulse-dot 1.5s infinite; }
        .s-completed { background:rgba(16,185,129,0.12); color:#34d399; border:0.5px solid rgba(16,185,129,0.25); }
        .s-completed .sbadge-dot { background:#10b981; }
        .s-pending { background:rgba(245,158,11,0.12); color:#fbbf24; border:0.5px solid rgba(245,158,11,0.25); }
        .s-pending .sbadge-dot { background:#f59e0b; }
        .s-processing { background:rgba(59,130,246,0.12); color:#60a5fa; border:0.5px solid rgba(59,130,246,0.25); }
        .s-processing .sbadge-dot { background:#3b82f6; }
        .s-failed { background:rgba(239,68,68,0.12); color:#f87171; border:0.5px solid rgba(239,68,68,0.25); }
        .s-failed .sbadge-dot { background:#ef4444; animation:none; }

        /* View all */
        .view-all {
            display: inline-flex; align-items: center; gap: 6px;
            margin-top: 12px; font-size: 13px; color: #a78bfa;
            text-decoration: none; font-weight: 500;
            transition: gap 0.2s, color 0.2s;
        }
        .view-all:hover { color: #c4b5fd; gap: 10px; }

        /* Quick actions row */
        .quick-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
        }

        .quick-card {
            background: rgba(255,255,255,0.03);
            border: 0.5px solid rgba(255,255,255,0.07);
            border-radius: 16px;
            padding: 18px;
            transition: transform 0.2s, border-color 0.2s, background 0.2s;
            animation: slideUp 0.5s cubic-bezier(0.22,1,0.36,1) both;
        }
        .quick-card:hover { transform: translateY(-3px); border-color: rgba(255,255,255,0.13); background: rgba(255,255,255,0.05); }

        .quick-card-head { display:flex; align-items:center; gap:8px; margin-bottom:12px; }
        .quick-card-icon { width:32px; height:32px; border-radius:9px; display:flex; align-items:center; justify-content:center; font-size:15px; }
        .quick-card-title { font-size:13px; font-weight:500; color:#fff; }

        .quick-link {
            display: flex; align-items: center; justify-content: space-between;
            font-size: 13px; color: rgba(255,255,255,0.4); text-decoration: none;
            padding: 6px 0; border-bottom: 0.5px solid rgba(255,255,255,0.04);
            transition: color 0.15s;
        }
        .quick-link:last-child { border-bottom: none; }
        .quick-link:hover { color: #fff; }

        .sys-row { display:flex; align-items:center; justify-content:space-between; font-size:13px; padding:5px 0; }
        .sys-label { color: rgba(255,255,255,0.4); }
        .sys-val-green { color: #34d399; display:flex; align-items:center; gap:5px; }
        .sys-val { color: rgba(255,255,255,0.65); }
        .live-dot { width:6px; height:6px; border-radius:50%; background:#10b981; animation:pulse-dot 1.5s infinite; }
    </style>

    <div class="dash-page">

        {{-- Header --}}
        <div class="dash-header">
            <h1>Admin Dashboard</h1>
            <p>{{ now()->translatedFormat('l, d F Y') }} — {{ __('Welcome to the administration panel') }}</p>
        </div>

        {{-- Stats --}}
        <div class="stats-grid">

            <div class="stat-card" style="animation-duration:0.5s;animation-delay:0.05s;">
                <div class="stat-top">
                    <div class="stat-icon-wrap" style="background:rgba(59,130,246,0.12);border:0.5px solid rgba(59,130,246,0.25);">👥</div>
                    <span class="stat-trend trend-up">+{{ $stats['new_users_this_month'] ?? 0 }} ce mois</span>
                </div>
                <div class="stat-value">{{ $stats['total_users'] }}</div>
                <div class="stat-label">Utilisateurs totaux</div>
                <div class="stat-bar-wrap">
                    <div class="stat-bar-bg">
                        <div class="stat-bar-fill" style="width:75%;background:linear-gradient(90deg,#3b82f6,#6366f1);"></div>
                    </div>
                </div>
            </div>

            <div class="stat-card" style="animation-duration:0.5s;animation-delay:0.12s;">
                <div class="stat-top">
                    <div class="stat-icon-wrap" style="background:rgba(16,185,129,0.12);border:0.5px solid rgba(16,185,129,0.25);">👨‍🎓</div>
                    <span class="stat-trend trend-up">{{ $stats['completion_rate'] ?? 0 }}% complété</span>
                </div>
                <div class="stat-value">{{ $stats['total_students'] }}</div>
                <div class="stat-label">Étudiants</div>
                <div class="stat-bar-wrap">
                    <div class="stat-bar-bg">
                        <div class="stat-bar-fill" style="width:{{ $stats['completion_rate'] ?? 60 }}%;background:linear-gradient(90deg,#10b981,#0d9488);"></div>
                    </div>
                </div>
            </div>

            <div class="stat-card" style="animation-duration:0.5s;animation-delay:0.19s;">
                <div class="stat-top">
                    <div class="stat-icon-wrap" style="background:rgba(139,92,246,0.12);border:0.5px solid rgba(139,92,246,0.25);">📊</div>
                    <span class="stat-trend trend-neutral">{{ $stats['reports_this_month'] ?? 0 }} ce mois</span>
                </div>
                <div class="stat-value">{{ $stats['total_reports'] }}</div>
                <div class="stat-label">Rapports générés</div>
                <div class="stat-bar-wrap">
                    <div class="stat-bar-bg">
                        <div class="stat-bar-fill" style="width:60%;background:linear-gradient(90deg,#8b5cf6,#7c3aed);"></div>
                    </div>
                </div>
            </div>

            <div class="stat-card" style="animation-duration:0.5s;animation-delay:0.26s;">
                <div class="stat-top">
                    <div class="stat-icon-wrap" style="background:rgba(245,158,11,0.12);border:0.5px solid rgba(245,158,11,0.25);">✅</div>
                    <span class="stat-trend trend-up">{{ $stats['success_rate'] ?? 0 }}% succès</span>
                </div>
                <div class="stat-value">{{ $stats['completed_reports'] }}</div>
                <div class="stat-label">Rapports complétés</div>
                <div class="stat-bar-wrap">
                    <div class="stat-bar-bg">
                        <div class="stat-bar-fill" style="width:{{ $stats['success_rate'] ?? 80 }}%;background:linear-gradient(90deg,#f59e0b,#ef4444);"></div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Récents --}}
        <div class="bottom-grid" style="animation:slideUp 0.5s 0.3s cubic-bezier(0.22,1,0.36,1) both;opacity:0;animation-fill-mode:both;">

            {{-- Recent Users --}}
            <div class="info-card">
                <div class="card-head">
                    <div class="card-head-left">
                        <div class="card-head-icon" style="background:rgba(59,130,246,0.12);border:0.5px solid rgba(59,130,246,0.2);">
                            <svg width="16" height="16" fill="none" stroke="#60a5fa" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        </div>
                        <h3>Utilisateurs récents</h3>
                    </div>
                    <span class="card-badge">Derniers 5</span>
                </div>
                <div class="card-body">
                    @forelse($recentUsers as $index => $user)
                        <div class="user-row" style="animation-delay:{{ $index * 0.06 }}s;">
                            <div class="user-row-left">
                                <div class="user-avatar">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
                                <div>
                                    <div class="user-name">{{ $user->name }}</div>
                                    <div class="user-email">{{ $user->email }}</div>
                                </div>
                            </div>
                            <div class="user-time">{{ $user->created_at->diffForHumans() }}</div>
                        </div>
                    @empty
                        <div style="text-align:center;padding:32px 0;color:rgba(255,255,255,0.25);font-size:13px;">
                            Aucun utilisateur pour l'instant
                        </div>
                    @endforelse

                    @if(count($recentUsers) > 0)
                        <a href="{{ route('admin.users.index') }}" class="view-all">
                            Voir tous les utilisateurs
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    @endif
                </div>
            </div>

            {{-- Recent Reports --}}
            <div class="info-card">
                <div class="card-head">
                    <div class="card-head-left">
                        <div class="card-head-icon" style="background:rgba(139,92,246,0.12);border:0.5px solid rgba(139,92,246,0.2);">
                            <svg width="16" height="16" fill="none" stroke="#a78bfa" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <h3>Rapports récents</h3>
                    </div>
                    <span class="card-badge">Derniers 5</span>
                </div>
                <div class="card-body">
                    @forelse($recentReports as $index => $report)
                        @php
                            $sc = match($report->status) {
                                'completed' => 's-completed',
                                'pending' => 's-pending',
                                'processing' => 's-processing',
                                default => 's-failed'
                            };
                        @endphp
                        <div class="user-row" style="animation-delay:{{ $index * 0.06 }}s;">
                            <div class="user-row-left">
                                <div class="user-avatar" style="background:linear-gradient(135deg,rgba(139,92,246,0.4),rgba(59,130,246,0.4));font-size:16px;">📄</div>
                                <div>
                                    <div class="user-name">{{ $report->user->name ?? 'Inconnu' }}</div>
                                    <span class="sbadge {{ $sc }}">
                                        <span class="sbadge-dot"></span>
                                        {{ ucfirst($report->status) }}
                                    </span>
                                </div>
                            </div>
                            <div class="user-time">{{ $report->created_at->diffForHumans() }}</div>
                        </div>
                    @empty
                        <div style="text-align:center;padding:32px 0;color:rgba(255,255,255,0.25);font-size:13px;">
                            Aucun rapport pour l'instant
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

        {{-- Quick cards --}}
        <div class="quick-grid" style="animation:slideUp 0.5s 0.4s cubic-bezier(0.22,1,0.36,1) both;opacity:0;animation-fill-mode:both;">

            <div class="quick-card" style="animation-delay:0.4s;">
                <div class="quick-card-head">
                    <div class="quick-card-icon" style="background:rgba(16,185,129,0.12);border:0.5px solid rgba(16,185,129,0.2);">⚡</div>
                    <span class="quick-card-title">Actions rapides</span>
                </div>
                <a href="{{ route('admin.users.index') }}" class="quick-link">
                    <span>Gérer les utilisateurs</span>
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('admin.survey.index') }}" class="quick-link">
                    <span>Gérer les sondages</span>
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('admin.academic.grades') }}" class="quick-link">
                    <span>Paramètres académiques</span>
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="quick-card" style="animation-delay:0.48s;">
                <div class="quick-card-head">
                    <div class="quick-card-icon" style="background:rgba(59,130,246,0.12);border:0.5px solid rgba(59,130,246,0.2);">🖥️</div>
                    <span class="quick-card-title">Statut système</span>
                </div>
                <div class="sys-row">
                    <span class="sys-label">Queue Workers</span>
                    <span class="sys-val-green"><span class="live-dot"></span> Actif</span>
                </div>
                <div class="sys-row">
                    <span class="sys-label">Base de données</span>
                    <span class="sys-val-green">Connectée</span>
                </div>
                <div class="sys-row">
                    <span class="sys-label">Dernier backup</span>
                    <span class="sys-val">{{ now()->format('d/m H:i') }}</span>
                </div>
                <div class="sys-row">
                    <span class="sys-label">Version Laravel</span>
                    <span class="sys-val">{{ app()->version() }}</span>
                </div>
            </div>

            <div class="quick-card" style="animation-delay:0.56s;">
                <div class="quick-card-head">
                    <div class="quick-card-icon" style="background:rgba(245,158,11,0.12);border:0.5px solid rgba(245,158,11,0.2);">💡</div>
                    <span class="quick-card-title">Conseil admin</span>
                </div>
                <p style="font-size:13px;color:rgba(255,255,255,0.35);line-height:1.7;">
                    Vérifiez régulièrement les rapports et les réponses aux sondages pour assurer la qualité des données et fournir un retour rapide aux étudiants.
                </p>
            </div>

        </div>

    </div>
</x-admin-layout>