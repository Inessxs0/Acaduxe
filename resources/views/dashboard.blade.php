<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 style="font-family:'Syne',sans-serif;font-size:20px;font-weight:700;color:#fff;">
                {{ __('Dashboard') }}
            </h2>
            <div style="font-size:13px;color:rgba(255,255,255,0.4);">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>
    </x-slot>

    <style>
        .dash-wrap {
            max-width: 1100px;
            margin: 0 auto;
            padding: 40px 24px;
        }

        /* Welcome card */
        .welcome-card {
            background: linear-gradient(135deg, rgba(124,58,237,0.3), rgba(13,148,136,0.2));
            border: 0.5px solid rgba(124,58,237,0.3);
            border-radius: 20px;
            padding: 36px 40px;
            margin-bottom: 32px;
            position: relative;
            overflow: hidden;
            animation: slideUp 0.6s cubic-bezier(0.22,1,0.36,1) both;
        }
        .welcome-card::before {
            content: '';
            position: absolute;
            top: -60px; right: -60px;
            width: 200px; height: 200px;
            background: rgba(124,58,237,0.15);
            border-radius: 50%;
            filter: blur(40px);
        }
        .welcome-card h3 {
            font-family: 'Syne', sans-serif;
            font-size: 28px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 8px;
        }
        .welcome-card p {
            font-size: 15px;
            color: rgba(255,255,255,0.55);
        }

        /* Action cards grid */
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .action-card {
            background: rgba(255,255,255,0.04);
            border: 0.5px solid rgba(255,255,255,0.1);
            border-radius: 16px;
            padding: 28px 24px;
            text-decoration: none;
            display: block;
            transition: background 0.2s, border-color 0.2s, transform 0.2s;
            animation: slideUp 0.6s cubic-bezier(0.22,1,0.36,1) both;
        }
        .action-card:nth-child(1) { animation-delay: 0.1s; }
        .action-card:nth-child(2) { animation-delay: 0.18s; }
        .action-card:nth-child(3) { animation-delay: 0.26s; }
        .action-card:hover {
            background: rgba(255,255,255,0.07);
            border-color: rgba(255,255,255,0.2);
            transform: translateY(-3px);
        }

        .action-icon {
            width: 52px; height: 52px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 18px;
        }
        .action-icon svg { width: 24px; height: 24px; }
        .icon-blue { background: rgba(59,130,246,0.15); border: 0.5px solid rgba(59,130,246,0.3); }
        .icon-blue svg { stroke: #60a5fa; }
        .icon-green { background: rgba(16,185,129,0.15); border: 0.5px solid rgba(16,185,129,0.3); }
        .icon-green svg { stroke: #34d399; }
        .icon-purple { background: rgba(124,58,237,0.15); border: 0.5px solid rgba(124,58,237,0.3); }
        .icon-purple svg { stroke: #a78bfa; }

        .action-card h3 {
            font-family: 'Syne', sans-serif;
            font-size: 17px;
            font-weight: 600;
            color: #fff;
            margin-bottom: 8px;
        }
        .action-card p {
            font-size: 13px;
            color: rgba(255,255,255,0.4);
            line-height: 1.6;
        }

        .action-arrow {
            margin-top: 20px;
            font-size: 13px;
            color: rgba(255,255,255,0.3);
            display: flex;
            align-items: center;
            gap: 6px;
            transition: color 0.2s, gap 0.2s;
        }
        .action-card:hover .action-arrow { color: rgba(255,255,255,0.7); gap: 10px; }

        /* How it works */
        .howto-card {
            background: rgba(255,255,255,0.03);
            border: 0.5px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            padding: 28px 32px;
            animation: slideUp 0.6s 0.32s cubic-bezier(0.22,1,0.36,1) both;
        }
        .howto-card h3 {
            font-family: 'Syne', sans-serif;
            font-size: 16px;
            font-weight: 600;
            color: #fff;
            margin-bottom: 20px;
        }
        .howto-steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
        }
        .howto-step {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            color: rgba(255,255,255,0.55);
        }
        .step-num {
            width: 28px; height: 28px;
            background: rgba(124,58,237,0.2);
            border: 0.5px solid rgba(124,58,237,0.4);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 12px;
            font-weight: 600;
            color: #a78bfa;
            flex-shrink: 0;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <div class="dash-wrap">

        {{-- Welcome --}}
        <div class="welcome-card">
            <h3>{{ __('Welcome back') }}, {{ Auth::user()->name }}! 👋</h3>
            <p>{{ __('Ready to continue your orientation journey?') }}</p>
        </div>

        {{-- Quick Actions --}}
        <div class="actions-grid">
            <a href="{{ route('student.wizard.step1') }}" class="action-card">
                <div class="action-icon icon-blue">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <h3>{{ __('Complete Your Profile') }}</h3>
                <p>{{ __('Add your personal information and academic details') }}</p>
                <div class="action-arrow">
                    {{ __('Get started') }}
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </div>
            </a>

            <a href="{{ route('student.survey.start') }}" class="action-card">
                <div class="action-icon icon-green">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h3>{{ __('Take the Survey') }}</h3>
                <p>{{ __('Discover your personality and career interests') }}</p>
                <div class="action-arrow">
                    {{ __('Start now') }}
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </div>
            </a>

            <a href="{{ route('student.report.history') }}" class="action-card">
                <div class="action-icon icon-purple">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h3>{{ __('View Reports') }}</h3>
                <p>{{ __('Access your orientation reports') }}</p>
                <div class="action-arrow">
                    {{ __('View all') }}
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </div>
            </a>
        </div>

        {{-- How it works --}}
        <div class="howto-card">
            <h3>💡 {{ __('How it works') }}</h3>
            <div class="howto-steps">
                <div class="howto-step">
                    <span class="step-num">1</span>
                    <span>{{ __('Complete your profile') }}</span>
                </div>
                <div class="howto-step">
                    <span class="step-num">2</span>
                    <span>{{ __('Add your grades') }}</span>
                </div>
                <div class="howto-step">
                    <span class="step-num">3</span>
                    <span>{{ __('Take the personality survey') }}</span>
                </div>
                <div class="howto-step">
                    <span class="step-num">4</span>
                    <span>{{ __('Get your personalized report') }}</span>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>