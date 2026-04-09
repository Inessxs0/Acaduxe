<x-admin-layout>
    <style>
        .create-container {
            max-width: 1100px;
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
        .form-card {
            background: rgba(15, 25, 45, 0.5);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            overflow: hidden;
            animation: fadeInUp 0.5s ease-out;
        }

        .card-header {
            padding: 20px 28px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            background: rgba(20, 30, 50, 0.4);
        }

        .card-body {
            padding: 28px;
        }

        /* Section Title */
        .section-title {
            font-size: 14px;
            font-weight: 600;
            color: rgba(255,255,255,0.7);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title i {
            color: #a78bfa;
        }

        /* Form Labels */
        .form-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 600;
            color: rgba(255,255,255,0.7);
            margin-bottom: 8px;
        }

        .form-label i {
            color: #a78bfa;
            font-size: 14px;
        }

        .required {
            color: #ef4444;
            font-size: 12px;
        }

        /* Form Inputs */
        .form-input, .form-textarea, .form-select {
            width: 100%;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            color: #fff;
            transition: all 0.2s ease;
        }

        .form-input:focus, .form-textarea:focus, .form-select:focus {
            outline: none;
            border-color: #8b5cf6;
            background: rgba(255,255,255,0.08);
            box-shadow: 0 0 0 3px rgba(139,92,246,0.2);
        }

        .form-textarea {
            resize: vertical;
            min-height: 120px;
        }

        .form-input::placeholder, .form-textarea::placeholder {
            color: rgba(255,255,255,0.3);
        }

        .form-select option {
            background: #1a1a2e;
            color: #fff;
        }

        /* Hint Text */
        .form-hint {
            font-size: 11px;
            color: rgba(255,255,255,0.35);
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .form-hint i {
            font-size: 10px;
        }

        /* Submit Button */
        .btn-submit {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            border: none;
            border-radius: 12px;
            padding: 12px 28px;
            font-size: 14px;
            font-weight: 600;
            color: white;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(59,130,246,0.4);
        }

        /* Divider */
        .form-divider {
            margin: 24px 0;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        /* Type Badge Preview */
        .type-preview {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 12px;
            padding: 12px;
            background: rgba(255,255,255,0.03);
            border-radius: 12px;
        }

        .type-preview-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 40px;
            font-size: 11px;
            font-weight: 500;
        }

        .preview-email {
            background: rgba(59,130,246,0.15);
            color: #60a5fa;
            border: 1px solid rgba(59,130,246,0.3);
        }

        .preview-sms {
            background: rgba(16,185,129,0.15);
            color: #34d399;
            border: 1px solid rgba(16,185,129,0.3);
        }

        .preview-push {
            background: rgba(139,92,246,0.15);
            color: #a78bfa;
            border: 1px solid rgba(139,92,246,0.3);
        }

        /* Users Select */
        .users-select {
            margin-top: 12px;
            background: rgba(255,255,255,0.03);
            border-radius: 16px;
            padding: 16px;
        }

        .users-select select {
            min-height: 150px;
        }

        @media (max-width: 768px) {
            .card-body {
                padding: 20px;
            }
        }
    </style>

    <div class="create-container">
        
        <!-- Back Button -->
        <a href="{{ route('admin.notifications.index') }}" class="back-link animate-fadeInUp">
            <i class="fas fa-arrow-left"></i> {{ __('Back to notifications') }}
        </a>
        
        <!-- Main Card -->
        <div class="form-card">
            <div class="card-header">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500/20 to-purple-500/20 flex items-center justify-center">
                        <i class="fas fa-bell text-xl text-blue-400"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">{{ __('Send Notification') }}</h2>
                        <p class="text-gray-400 text-sm mt-1">{{ __('Create and send notifications to your users') }}</p>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <form method="POST" action="{{ route('admin.notifications.store') }}">
                    @csrf
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        
                        <!-- Colonne gauche -->
                        <div class="animate-fadeInLeft delay-100">
                            <div class="section-title">
                                <i class="fas fa-envelope"></i>
                                <span>{{ __('Message Content') }}</span>
                            </div>
                            
                            <!-- Title -->
                            <div class="mb-4">
                                <label for="title" class="form-label">
                                    <i class="fas fa-heading"></i>
                                    <span>{{ __('Notification Title') }}</span>
                                    <span class="required">*</span>
                                </label>
                                <input type="text" name="title" id="title" class="form-input" 
                                       placeholder="{{ __('Enter notification title') }}" required>
                                <div class="form-hint">
                                    <i class="fas fa-info-circle"></i>
                                    <span>{{ __('A clear, concise title for your notification') }}</span>
                                </div>
                                @error('title') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                            </div>
                            
                            <!-- Message -->
                            <div class="mb-4">
                                <label for="message" class="form-label">
                                    <i class="fas fa-comment-dots"></i>
                                    <span>{{ __('Notification Message') }}</span>
                                    <span class="required">*</span>
                                </label>
                                <textarea name="message" id="message" rows="5" class="form-textarea" 
                                          placeholder="{{ __('Enter your notification message here...') }}" required></textarea>
                                <div class="form-hint">
                                    <i class="fas fa-info-circle"></i>
                                    <span>{{ __('The main content of your notification') }}</span>
                                </div>
                                @error('message') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                            </div>
                        </div>
                        
                        <!-- Colonne droite -->
                        <div class="animate-fadeInRight delay-200">
                            <div class="section-title">
                                <i class="fas fa-cog"></i>
                                <span>{{ __('Delivery Settings') }}</span>
                            </div>
                            
                            <!-- Type -->
                            <div class="mb-4">
                                <label for="type" class="form-label">
                                    <i class="fas fa-tag"></i>
                                    <span>{{ __('Notification Type') }}</span>
                                    <span class="required">*</span>
                                </label>
                                <select name="type" id="type" class="form-select" required>
                                    <option value="all">{{ __('All channels (Email + SMS + Push)') }}</option>
                                    <option value="email">{{ __('Email only') }}</option>
                                    <option value="sms">{{ __('SMS only') }}</option>
                                    <option value="push">{{ __('Push notification only') }}</option>
                                </select>
                                
                                <!-- Type Preview -->
                                <div class="type-preview" id="typePreview">
                                    <span class="type-preview-item preview-email"><i class="fas fa-envelope"></i> {{ __('Email') }}</span>
                                    <span class="type-preview-item preview-sms"><i class="fas fa-sms"></i> {{ __('SMS') }}</span>
                                    <span class="type-preview-item preview-push"><i class="fas fa-bell"></i> {{ __('Push') }}</span>
                                </div>
                                
                                @error('type') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                            </div>
                            
                            <!-- Target -->
                            <div class="mb-4">
                                <label for="target" class="form-label">
                                    <i class="fas fa-bullseye"></i>
                                    <span>{{ __('Target Audience') }}</span>
                                    <span class="required">*</span>
                                </label>
                                <select name="target" id="target" class="form-select" required>
                                    <option value="all">{{ __('All users') }}</option>
                                    <option value="students">{{ __('Students only') }}</option>
                                    <option value="admins">{{ __('Admins only') }}</option>
                                    <option value="specific">{{ __('Specific users') }}</option>
                                </select>
                                @error('target') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                            </div>
                            
                            <!-- Specific Users Select -->
                            <div id="users-select" class="users-select" style="display: none;">
                                <label class="form-label">
                                    <i class="fas fa-users"></i>
                                    <span>{{ __('Select Users') }}</span>
                                </label>
                                <select name="target_users[]" multiple class="form-select" style="min-height: 150px;">
                                    @foreach(\App\Models\User::all() as $user)
                                        <option value="{{ $user->id }}">
                                            <i class="fas fa-user"></i> {{ $user->name }} ({{ $user->email }})
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-hint">
                                    <i class="fas fa-info-circle"></i>
                                    <span>{{ __('Hold Ctrl/Cmd to select multiple users') }}</span>
                                </div>
                            </div>
                            
                            <!-- Schedule -->
                            <div class="mb-4">
                                <label for="scheduled_at" class="form-label">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span>{{ __('Schedule (Optional)') }}</span>
                                </label>
                                <input type="datetime-local" name="scheduled_at" id="scheduled_at" class="form-input">
                                <div class="form-hint">
                                    <i class="fas fa-info-circle"></i>
                                    <span>{{ __('Leave empty to send immediately') }}</span>
                                </div>
                                @error('scheduled_at') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="form-divider"></div>
                    <div class="flex justify-end animate-fadeInUp delay-300">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-paper-plane"></i> {{ __('Send Notification') }}
                        </button>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>

    <script>
        // Toggle specific users select
        const targetSelect = document.getElementById('target');
        const usersSelect = document.getElementById('users-select');
        
        targetSelect.addEventListener('change', function() {
            usersSelect.style.display = this.value === 'specific' ? 'block' : 'none';
        });
        
        // Update type preview
        const typeSelect = document.getElementById('type');
        const typePreview = document.getElementById('typePreview');
        
        function updateTypePreview() {
            const selectedType = typeSelect.value;
            const previewItems = typePreview.querySelectorAll('.type-preview-item');
            
            previewItems.forEach(item => {
                item.style.opacity = '0.5';
                item.style.filter = 'grayscale(0.5)';
            });
            
            if (selectedType === 'all' || selectedType === 'email') {
                document.querySelector('.preview-email').style.opacity = '1';
                document.querySelector('.preview-email').style.filter = 'grayscale(0)';
            }
            if (selectedType === 'all' || selectedType === 'sms') {
                document.querySelector('.preview-sms').style.opacity = '1';
                document.querySelector('.preview-sms').style.filter = 'grayscale(0)';
            }
            if (selectedType === 'all' || selectedType === 'push') {
                document.querySelector('.preview-push').style.opacity = '1';
                document.querySelector('.preview-push').style.filter = 'grayscale(0)';
            }
        }
        
        typeSelect.addEventListener('change', updateTypePreview);
        updateTypePreview();
    </script>
</x-admin-layout>