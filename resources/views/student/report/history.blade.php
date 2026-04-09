<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 style="font-family:'Syne',sans-serif;font-size:20px;font-weight:700;color:#fff;">
                {{ __('My Reports') }} 📄
            </h2>
            <div style="font-size:13px;color:rgba(255,255,255,0.4);">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>
    </x-slot>

    <style>
        .reports-wrap {
            max-width: 1100px;
            margin: 0 auto;
            padding: 40px 24px;
        }

        .reports-header {
            margin-bottom: 32px;
        }

        .reports-header h1 {
            font-family: 'Syne', sans-serif;
            font-size: 28px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 8px;
        }

        .reports-header p {
            font-size: 14px;
            color: rgba(255,255,255,0.45);
        }

        .reports-grid {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .report-card {
            background: rgba(255,255,255,0.04);
            border: 0.5px solid rgba(255,255,255,0.1);
            border-radius: 16px;
            padding: 20px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background 0.2s, border-color 0.2s;
            animation: slideUp 0.5s cubic-bezier(0.22,1,0.36,1) both;
        }

        .report-card:hover {
            background: rgba(255,255,255,0.07);
            border-color: rgba(255,255,255,0.2);
        }

        .report-info h3 {
            font-family: 'Syne', sans-serif;
            font-size: 17px;
            font-weight: 600;
            color: #fff;
            margin-bottom: 6px;
        }

        .report-meta {
            display: flex;
            gap: 16px;
            font-size: 12px;
            color: rgba(255,255,255,0.4);
        }

        .report-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            background: rgba(16,185,129,0.15);
            border: 0.5px solid rgba(16,185,129,0.3);
            border-radius: 30px;
            font-size: 11px;
            font-weight: 500;
            color: #34d399;
        }

        .report-actions {
            display: flex;
            gap: 12px;
        }

        .btn-view {
            background: rgba(124,58,237,0.15);
            border: 0.5px solid rgba(124,58,237,0.3);
            border-radius: 40px;
            padding: 8px 20px;
            font-size: 13px;
            font-weight: 500;
            color: #a78bfa;
            text-decoration: none;
            transition: background 0.2s;
        }

        .btn-view:hover {
            background: rgba(124,58,237,0.25);
            color: #c4b5fd;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: rgba(255,255,255,0.03);
            border: 0.5px solid rgba(255,255,255,0.08);
            border-radius: 20px;
        }

        .empty-state svg {
            width: 60px;
            height: 60px;
            stroke: rgba(255,255,255,0.2);
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-family: 'Syne', sans-serif;
            font-size: 18px;
            font-weight: 600;
            color: #fff;
            margin-bottom: 8px;
        }

        .empty-state p {
            font-size: 14px;
            color: rgba(255,255,255,0.4);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <div class="reports-wrap">
        
        <div class="reports-header">
            <h1>{{ __('My Orientation Reports') }}</h1>
            <p>{{ __('Here you can find all your generated orientation reports') }}</p>
        </div>

        @if($reports->count() > 0)
            <div class="reports-grid">
                @foreach($reports as $report)
                    <div class="report-card" style="animation-delay: {{ $loop->index * 0.05 }}s">
                        <div class="report-info">
                            <h3>{{ $report->title ?? 'Rapport d\'orientation' }}</h3>
                            <div class="report-meta">
                                <span>{{ $report->created_at->format('d/m/Y H:i') }}</span>
                                <span class="report-status">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                                    {{ __('Completed') }}
                                </span>
                            </div>
                        </div>
                        <div class="report-actions">
                            <a href="{{ route('student.report.show', $report->id) }}" class="btn-view">
                                {{ __('View Report') }} →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <h3>{{ __('No reports yet') }}</h3>
                <p>{{ __('Complete your profile and take the survey to generate your first orientation report.') }}</p>
            </div>
        @endif

    </div>
</x-app-layout>