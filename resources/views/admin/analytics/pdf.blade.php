<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Acaduxe - Analytics Report</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', 'Segoe UI', Arial, sans-serif;
            background: #fff;
            color: #1a1a2e;
            line-height: 1.5;
            padding: 20px;
        }
        
        /* Header */
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e0e7ff;
        }
        
        .logo {
            font-size: 28px;
            font-weight: 800;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
        }
        
        .title {
            font-size: 22px;
            font-weight: 700;
            color: #1e293b;
            margin-top: 10px;
        }
        
        .date {
            color: #64748b;
            font-size: 11px;
            margin-top: 8px;
        }
        
        /* Sections */
        .section {
            margin-bottom: 30px;
            page-break-inside: avoid;
        }
        
        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
            border-left: 4px solid #8b5cf6;
            padding-left: 12px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        /* Stats Grid */
        .stats-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 18px 15px;
            flex: 1;
            min-width: 120px;
            text-align: center;
            transition: all 0.2s;
        }
        
        .stat-icon {
            font-size: 28px;
            margin-bottom: 8px;
        }
        
        .stat-value {
            font-size: 28px;
            font-weight: 800;
            color: #1e293b;
            line-height: 1.2;
        }
        
        .stat-label {
            font-size: 11px;
            color: #64748b;
            margin-top: 6px;
            font-weight: 500;
        }
        
        .stat-sub {
            font-size: 9px;
            color: #94a3b8;
            margin-top: 4px;
        }
        
        /* Tables */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        
        .data-table th {
            background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
            padding: 12px 15px;
            text-align: left;
            font-size: 12px;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #cbd5e1;
        }
        
        .data-table td {
            padding: 10px 15px;
            font-size: 13px;
            color: #334155;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .data-table tr:last-child td {
            border-bottom: none;
        }
        
        .data-table tr:hover td {
            background: #f8fafc;
        }
        
        /* Badges */
        .badge {
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
            color: #4338ca;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            display: inline-block;
            margin: 2px;
        }
        
        .badge-blue {
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
            color: #1e40af;
        }
        
        .badge-green {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #065f46;
        }
        
        .badge-purple {
            background: linear-gradient(135deg, #ede9fe, #ddd6fe);
            color: #5b21b6;
        }
        
        .badge-red {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #991b1b;
        }
        
        /* Paths container */
        .paths-container {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px;
        }
        
        /* Footer */
        .footer {
            text-align: center;
            font-size: 9px;
            color: #94a3b8;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }
        
        /* Page break */
        .page-break {
            page-break-before: always;
        }
        
        /* Color classes */
        .text-primary { color: #3b82f6; }
        .text-success { color: #10b981; }
        .text-warning { color: #f59e0b; }
        .text-danger { color: #ef4444; }
        .text-purple { color: #8b5cf6; }
        
        .bg-primary { background: #eff6ff; }
        .bg-success { background: #ecfdf5; }
        .bg-warning { background: #fffbeb; }
        .bg-danger { background: #fef2f2; }
        .bg-purple { background: #f5f3ff; }
    </style>
</head>
<body>
    
    <!-- Header -->
    <div class="header">
        <div class="logo">Acaduxe</div>
        <div class="title">Analytics Report</div>
        <div class="date">Generated on: {{ now()->format('d/m/Y H:i:s') }}</div>
    </div>
    
    <!-- Section 1: Statistiques générales -->
    <div class="section">
        <div class="section-title">
            📊 General Statistics
        </div>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-value">{{ $totalUsers }}</div>
                <div class="stat-label">Total Users</div>
                <div class="stat-sub">Platform users</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">👨‍🎓</div>
                <div class="stat-value">{{ $totalStudents }}</div>
                <div class="stat-label">Students</div>
                <div class="stat-sub">Active learners</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📄</div>
                <div class="stat-value">{{ $totalReports }}</div>
                <div class="stat-label">Reports</div>
                <div class="stat-sub">Generated</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📈</div>
                <div class="stat-value">{{ $completionRate }}%</div>
                <div class="stat-label">Completion Rate</div>
                <div class="stat-sub">Overall progress</div>
            </div>
        </div>
    </div>
    
    <!-- Section 2: Parcours recommandés -->
    <div class="section">
        <div class="section-title">
            🎓 Most Recommended Academic Paths
        </div>
        @if(count($topPaths) > 0)
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Academic Path</th>
                        <th style="width: 100px; text-align: center;">Recommendations</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topPaths as $path => $count)
                        <tr>
                            <td>
                                <span class="badge badge-purple">
                                    <i>📚</i> {{ $path }}
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <span class="badge badge-blue">{{ $count }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="color: #94a3b8; font-style: italic; padding: 20px; text-align: center;">No path recommendations available</p>
        @endif
    </div>
    
    <!-- Section 3: Faiblesses communes -->
    <div class="section">
        <div class="section-title">
            📉 Common Weaknesses
        </div>
        @if(count($commonWeaknesses) > 0)
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Weakness Area</th>
                        <th style="width: 100px; text-align: center;">Frequency</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($commonWeaknesses as $weakness => $count)
                        <tr>
                            <td>
                                <span class="badge badge-red">
                                    <i>⚠️</i> {{ $weakness }}
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <span class="badge badge-red">{{ $count }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="color: #94a3b8; font-style: italic; padding: 20px; text-align: center;">No weakness data available</p>
        @endif
    </div>
    
    <!-- Section 4: Métiers recommandés -->
    <div class="section">
        <div class="section-title">
            💼 Most Recommended Careers
        </div>
        @if(count($topCareersList) > 0)
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Career Path</th>
                        <th style="width: 100px; text-align: center;">Recommendations</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topCareersList as $career => $count)
                        <tr>
                            <td>
                                <span class="badge badge-green">
                                    <i>🎯</i> {{ $career }}
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <span class="badge badge-green">{{ $count }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="color: #94a3b8; font-style: italic; padding: 20px; text-align: center;">No career recommendations available</p>
        @endif
    </div>
    
    <!-- Footer -->
    <div class="footer">
        <p>Acaduxe Platform - Confidential Report</p>
        <p>© {{ date('Y') }} Acaduxe - All Rights Reserved</p>
    </div>
    
</body>
</html>