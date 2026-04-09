<x-admin-layout>
    <style>
        .create-container {
            max-width: 800px;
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
        .form-input, .form-select {
            width: 100%;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            color: #fff;
            transition: all 0.2s ease;
        }

        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: #8b5cf6;
            background: rgba(255,255,255,0.08);
            box-shadow: 0 0 0 3px rgba(139,92,246,0.2);
        }

        .form-input::placeholder {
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
            background: linear-gradient(135deg, #10b981, #059669);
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
            box-shadow: 0 8px 20px rgba(16,185,129,0.4);
        }

        /* Divider */
        .form-divider {
            margin: 24px 0;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        /* Error message */
        .error-message {
            color: #f87171;
            font-size: 12px;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* User Avatar Preview */
        .user-preview {
            background: rgba(255,255,255,0.03);
            border-radius: 12px;
            padding: 12px;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-preview.hidden {
            display: none;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, #8b5cf6, #3b82f6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 16px;
            color: white;
        }

        .user-info {
            flex: 1;
        }

        .user-name {
            font-size: 14px;
            font-weight: 600;
            color: #fff;
        }

        .user-email {
            font-size: 11px;
            color: rgba(255,255,255,0.5);
        }

        @media (max-width: 768px) {
            .card-body {
                padding: 20px;
            }
        }
    </style>

    <div class="create-container">
        
        <!-- Back Button -->
        <a href="{{ route('admin.monetization.affiliates') }}" class="back-link animate-fadeInUp">
            <i class="fas fa-arrow-left"></i> {{ __('Back to affiliates') }}
        </a>
        
        <!-- Main Card -->
        <div class="form-card">
            <div class="card-header">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center">
                        <i class="fas fa-handshake text-xl text-purple-400"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">{{ __('Add New Affiliate') }}</h2>
                        <p class="text-gray-400 text-sm mt-1">{{ __('Add a student as an affiliate partner') }}</p>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <form method="POST" action="{{ route('admin.monetization.affiliates-store') }}">
                    @csrf
                    
                    <div class="animate-fadeInLeft delay-100">
                        <div class="section-title">
                            <i class="fas fa-user-plus"></i>
                            <span>{{ __('Affiliate Information') }}</span>
                        </div>
                        
                        <!-- Student Selection -->
                        <div class="mb-4">
                            <label for="user_id" class="form-label">
                                <i class="fas fa-graduation-cap"></i>
                                <span>{{ __('Select Student') }}</span>
                                <span class="required">*</span>
                            </label>
                            <select name="user_id" id="user_id" class="form-select" required>
                                <option value="">{{ __('-- Select a student --') }}</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" data-name="{{ $user->name }}" data-email="{{ $user->email }}">
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                        </div>
                        
                        <!-- User Preview -->
                        <div id="userPreview" class="user-preview hidden">
                            <div class="user-avatar" id="userAvatar">JS</div>
                            <div class="user-info">
                                <div class="user-name" id="userName">-</div>
                                <div class="user-email" id="userEmail">-</div>
                            </div>
                        </div>
                        
                        <!-- Commission Rate -->
                        <div class="mb-4">
                            <label for="commission_rate" class="form-label">
                                <i class="fas fa-percent"></i>
                                <span>{{ __('Commission Rate (%)') }}</span>
                                <span class="required">*</span>
                            </label>
                            <input type="number" step="0.1" min="0" max="100" name="commission_rate" id="commission_rate" 
                                   class="form-input" placeholder="{{ __('5, 10, 15...') }}" required>
                            <div class="form-hint">
                                <i class="fas fa-info-circle"></i>
                                <span>{{ __('Percentage of each sale that goes to the affiliate') }}</span>
                            </div>
                            @error('commission_rate') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="form-divider"></div>
                    <div class="flex justify-end animate-fadeInUp delay-200">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> {{ __('Create Affiliate') }}
                        </button>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>

    <script>
        const userSelect = document.getElementById('user_id');
        const userPreview = document.getElementById('userPreview');
        const userAvatar = document.getElementById('userAvatar');
        const userName = document.getElementById('userName');
        const userEmail = document.getElementById('userEmail');

        userSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const name = selectedOption.getAttribute('data-name');
            const email = selectedOption.getAttribute('data-email');
            
            if (this.value && name) {
                userPreview.classList.remove('hidden');
                userName.textContent = name;
                userEmail.textContent = email;
                
                // Generate avatar initials
                const initials = name.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase();
                userAvatar.textContent = initials;
            } else {
                userPreview.classList.add('hidden');
            }
        });
    </script>
</x-admin-layout>