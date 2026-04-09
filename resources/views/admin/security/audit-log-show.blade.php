<x-admin-layout>
    <style>
        .audit-detail-container {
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

        .animate-fadeInUp { animation: fadeInUp 0.5s ease-out forwards; }
        .animate-fadeInLeft { animation: fadeInLeft 0.4s ease-out forwards; }
        .animate-fadeInRight { animation: fadeInRight 0.4s ease-out forwards; }

        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }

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
        .info-card {
            background: rgba(15, 25, 45, 0.5);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .info-card:hover {
            border-color: rgba(139, 92, 246, 0.3);
        }

        .card-header {
            padding: 20px 28px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            background: rgba(20, 30, 50, 0.4);
        }

        .card-body {
            padding: 28px;
        }

        /* Header Icon */
        .header-icon {
            width: 56px;
            height: 56px;
            border-radius: 18px;
            background: linear-gradient(135deg, rgba(59,130,246,0.2), rgba(139,92,246,0.2));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 16px;
        }

        .header-title {
            font-family: 'Syne', sans-serif;
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(135deg, #fff, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
        }

        .header-subtitle {
            font-size: 13px;
            color: rgba(255,255,255,0.5);
            line-height: 1.5;
        }

        /* Log ID Badge */
        .log-id-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(139,92,246,0.15);
            border: 1px solid rgba(139,92,246,0.3);
            border-radius: 40px;
            padding: 6px 16px;
            font-size: 12px;
            font-weight: 500;
            color: #a78bfa;
        }

        /* Detail Items */
        .detail-item {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            padding: 16px 0;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }

        .detail-item:last-child {
            border-bottom: none;
        }

        .detail-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: rgba(255,255,255,0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .detail-content {
            flex: 1;
        }

        .detail-label {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255,255,255,0.5);
            margin-bottom: 6px;
        }

        .detail-value {
            font-size: 14px;
            font-weight: 500;
            color: #fff;
            word-break: break-word;
        }

        .detail-value-mono {
            font-family: monospace;
            font-size: 13px;
            background: rgba(0,0,0,0.3);
            padding: 4px 10px;
            border-radius: 8px;
            display: inline-block;
        }

        /* Action Badge */
        .action-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 16px;
            border-radius: 40px;
            font-size: 13px;
            font-weight: 600;
        }

        .action-create {
            background: rgba(16,185,129,0.15);
            color: #34d399;
            border: 1px solid rgba(16,185,129,0.3);
        }

        .action-update {
            background: rgba(59,130,246,0.15);
            color: #60a5fa;
            border: 1px solid rgba(59,130,246,0.3);
        }

        .action-delete {
            background: rgba(239,68,68,0.15);
            color: #f87171;
            border: 1px solid rgba(239,68,68,0.3);
        }

        .action-login {
            background: rgba(139,92,246,0.15);
            color: #a78bfa;
            border: 1px solid rgba(139,92,246,0.3);
        }

        .action-default {
            background: rgba(255,255,255,0.08);
            color: rgba(255,255,255,0.7);
            border: 1px solid rgba(255,255,255,0.15);
        }

        /* Method Badge */
        .method-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 40px;
            font-size: 11px;
            font-weight: 600;
        }

        .method-get {
            background: rgba(100,116,139,0.2);
            color: #94a3b8;
        }

        .method-post {
            background: rgba(59,130,246,0.15);
            color: #60a5fa;
        }

        .method-put {
            background: rgba(245,158,11,0.15);
            color: #fbbf24;
        }

        .method-delete {
            background: rgba(239,68,68,0.15);
            color: #f87171;
        }

        /* User Avatar */
        .user-avatar-large {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 700;
            color: white;
        }

        /* JSON Preview */
        .json-card {
            background: rgba(15, 25, 45, 0.5);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .json-header {
            padding: 16px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .json-header i {
            font-size: 18px;
            color: #a78bfa;
        }

        .json-header h3 {
            font-size: 16px;
            font-weight: 600;
            color: #fff;
            margin: 0;
        }

        .json-body {
            padding: 20px;
        }

        .json-preview {
            background: rgba(0,0,0,0.3);
            border-radius: 12px;
            padding: 16px;
            overflow-x: auto;
            font-family: 'Monaco', 'Menlo', monospace;
            font-size: 12px;
            color: #a78bfa;
            line-height: 1.5;
        }

        /* Empty State */
        .empty-json {
            text-align: center;
            padding: 40px 20px;
            color: rgba(255,255,255,0.4);
        }

        .empty-json i {
            font-size: 48px;
            margin-bottom: 12px;
            opacity: 0.3;
        }
    </style>

    <div class="audit-detail-container">
        
        <!-- Back Button -->
        <a href="{{ route('admin.security.audit-logs') }}" class="back-link animate-fadeInUp">
            <i class="fas fa-arrow-left"></i> {{ __('Back to audit logs') }}
        </a>
        
        <!-- Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Colonne gauche - Informations principales -->
            <div class="lg:col-span-2 animate-fadeInLeft delay-100">
                <div class="info-card">
                    <div class="card-header">
                        <div class="flex flex-wrap justify-between items-center gap-4">
                            <div class="flex items-center gap-3">
                                <div class="header-icon">
                                    <i class="fas fa-history text-blue-400"></i>
                                </div>
                                <div>
                                    <div class="header-title">{{ __('Audit Log Details') }}</div>
                                    <div class="header-subtitle">{{ __('Complete information about this event') }}</div>
                                </div>
                            </div>
                            <div class="log-id-badge">
                                <i class="fas fa-hashtag"></i> {{ __('Log ID') }}: {{ $log->id }}
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        
                        <!-- Action -->
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-tag text-purple-400"></i>
                            </div>
                            <div class="detail-content">
                                <div class="detail-label">{{ __('Action') }}</div>
                                <div>
                                    <span class="action-badge 
                                        {{ str_contains($log->action, 'CREATE') ? 'action-create' : '' }}
                                        {{ str_contains($log->action, 'UPDATE') ? 'action-update' : '' }}
                                        {{ str_contains($log->action, 'DELETE') ? 'action-delete' : '' }}
                                        {{ str_contains($log->action, 'LOGIN') ? 'action-login' : '' }}
                                        {{ !str_contains($log->action, 'CREATE') && !str_contains($log->action, 'UPDATE') && !str_contains($log->action, 'DELETE') && !str_contains($log->action, 'LOGIN') ? 'action-default' : '' }}">
                                        <i class="fas 
                                            {{ str_contains($log->action, 'CREATE') ? 'fa-plus-circle' : '' }}
                                            {{ str_contains($log->action, 'UPDATE') ? 'fa-edit' : '' }}
                                            {{ str_contains($log->action, 'DELETE') ? 'fa-trash-alt' : '' }}
                                            {{ str_contains($log->action, 'LOGIN') ? 'fa-sign-in-alt' : '' }}
                                            {{ !str_contains($log->action, 'CREATE') && !str_contains($log->action, 'UPDATE') && !str_contains($log->action, 'DELETE') && !str_contains($log->action, 'LOGIN') ? 'fa-history' : '' }}"></i>
                                        {{ $log->action }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Date & Time -->
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-calendar-alt text-blue-400"></i>
                            </div>
                            <div class="detail-content">
                                <div class="detail-label">{{ __('Date & Time') }}</div>
                                <div class="detail-value">
                                    {{ $log->created_at->format('d/m/Y H:i:s') }}
                                    <span class="text-gray-500 text-xs ml-2">({{ $log->created_at->diffForHumans() }})</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- User -->
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-user text-green-400"></i>
                            </div>
                            <div class="detail-content">
                                <div class="detail-label">{{ __('User') }}</div>
                                <div class="flex items-center gap-3">
                                    <div class="user-avatar-large">
                                        {{ substr($log->user->name ?? 'U', 0, 2) }}
                                    </div>
                                    <div>
                                        <div class="detail-value">{{ $log->user->name ?? 'N/A' }}</div>
                                        <div class="text-xs text-gray-500">{{ $log->user->email ?? 'N/A' }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Method -->
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-code-branch text-yellow-400"></i>
                            </div>
                            <div class="detail-content">
                                <div class="detail-label">{{ __('Method') }}</div>
                                <div>
                                    <span class="method-badge 
                                        {{ $log->method == 'GET' ? 'method-get' : '' }}
                                        {{ $log->method == 'POST' ? 'method-post' : '' }}
                                        {{ $log->method == 'PUT' ? 'method-put' : '' }}
                                        {{ $log->method == 'DELETE' ? 'method-delete' : '' }}">
                                        {{ $log->method }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Path -->
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-folder-open text-orange-400"></i>
                            </div>
                            <div class="detail-content">
                                <div class="detail-label">{{ __('Path') }}</div>
                                <div class="detail-value-mono">{{ $log->path }}</div>
                            </div>
                        </div>
                        
                        <!-- IP Address -->
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-network-wired text-red-400"></i>
                            </div>
                            <div class="detail-content">
                                <div class="detail-label">{{ __('IP Address') }}</div>
                                <div class="detail-value-mono">{{ $log->ip_address }}</div>
                            </div>
                        </div>
                        
                        <!-- User Agent -->
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-laptop-code text-indigo-400"></i>
                            </div>
                            <div class="detail-content">
                                <div class="detail-label">{{ __('User Agent') }}</div>
                                <div class="detail-value text-sm">{{ $log->user_agent ?? 'N/A' }}</div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
            
            <!-- Colonne droite - Données JSON -->
            <div class="animate-fadeInRight delay-200">
                
                <!-- Old Data -->
                @if($log->old_data)
                <div class="json-card mb-6">
                    <div class="json-header">
                        <i class="fas fa-database"></i>
                        <h3>{{ __('Old Data') }}</h3>
                    </div>
                    <div class="json-body">
                        <div class="json-preview">
                            <pre style="margin: 0; white-space: pre-wrap; word-break: break-word;">{{ json_encode($log->old_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                        </div>
                    </div>
                </div>
                @endif
                
                <!-- New Data -->
                @if($log->new_data)
                <div class="json-card mb-6">
                    <div class="json-header">
                        <i class="fas fa-database"></i>
                        <h3>{{ __('New Data') }}</h3>
                    </div>
                    <div class="json-body">
                        <div class="json-preview">
                            <pre style="margin: 0; white-space: pre-wrap; word-break: break-word;">{{ json_encode($log->new_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                        </div>
                    </div>
                </div>
                @endif
                
                <!-- Metadata -->
                @if($log->metadata)
                <div class="json-card">
                    <div class="json-header">
                        <i class="fas fa-chart-line"></i>
                        <h3>{{ __('Metadata') }}</h3>
                    </div>
                    <div class="json-body">
                        <div class="json-preview">
                            <pre style="margin: 0; white-space: pre-wrap; word-break: break-word;">{{ json_encode($log->metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                        </div>
                    </div>
                </div>
                @endif
                
                <!-- Empty State -->
                @if(!$log->old_data && !$log->new_data && !$log->metadata)
                <div class="json-card">
                    <div class="json-header">
                        <i class="fas fa-code"></i>
                        <h3>{{ __('Request Data') }}</h3>
                    </div>
                    <div class="json-body">
                        <div class="empty-json">
                            <i class="fas fa-inbox"></i>
                            <p>{{ __('No additional data available for this log entry.') }}</p>
                        </div>
                    </div>
                </div>
                @endif
                
            </div>
        </div>
        
    </div>
</x-admin-layout>