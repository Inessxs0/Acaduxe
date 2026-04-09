<x-admin-layout>
    <style>
        .edit-container {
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
        .edit-card {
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

        /* Form Styles */
        .form-group {
            margin-bottom: 24px;
        }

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

        .form-label .required {
            color: #ef4444;
            font-size: 12px;
        }

        .form-input {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            font-size: 14px;
            color: #fff;
            transition: all 0.2s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: #8b5cf6;
            background: rgba(255,255,255,0.08);
            box-shadow: 0 0 0 3px rgba(139,92,246,0.2);
        }

        .form-input::placeholder {
            color: rgba(255,255,255,0.3);
        }

        /* Password Hint */
        .password-hint {
            font-size: 11px;
            color: rgba(255,255,255,0.4);
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .password-hint i {
            font-size: 10px;
        }

        /* User Avatar */
        .user-avatar-section {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 28px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .user-avatar-large {
            width: 64px;
            height: 64px;
            border-radius: 20px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: 700;
            color: white;
            box-shadow: 0 8px 20px rgba(59,130,246,0.3);
        }

        .user-info-text h3 {
            font-size: 18px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 4px;
        }

        .user-info-text p {
            font-size: 13px;
            color: rgba(255,255,255,0.5);
        }

        /* Buttons */
        .btn-save {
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

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(59,130,246,0.4);
        }

        .btn-cancel {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 12px 24px;
            font-size: 14px;
            font-weight: 500;
            color: rgba(255,255,255,0.7);
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-cancel:hover {
            background: rgba(255,255,255,0.12);
            color: #fff;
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

        /* Divider */
        .form-divider {
            margin: 24px 0;
            border-top: 1px solid rgba(255,255,255,0.08);
            position: relative;
        }

        .form-divider span {
            position: absolute;
            top: -10px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(15, 25, 45, 0.8);
            padding: 0 12px;
            font-size: 11px;
            color: rgba(255,255,255,0.4);
            backdrop-filter: blur(8px);
        }

        /* Role Select */
        .role-select {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            color: #fff;
            width: 100%;
            cursor: pointer;
        }

        .role-select option {
            background: #1a1a2e;
            color: #fff;
        }

        /* Checkbox */
        .checkbox-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 16px;
            padding: 12px;
            background: rgba(255,255,255,0.03);
            border-radius: 12px;
        }

        .checkbox-wrapper input {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #8b5cf6;
        }

        .checkbox-wrapper label {
            font-size: 13px;
            color: rgba(255,255,255,0.7);
            cursor: pointer;
        }
    </style>

    <div class="edit-container">
        
        <!-- Back Button -->
        <a href="{{ route('admin.users.show', $user->id) }}" class="back-link">
            <i class="fas fa-arrow-left"></i> {{ __('Back to user') }}
        </a>
        
        <!-- Main Card -->
        <div class="edit-card">
            <div class="card-header">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-yellow-500/20 to-orange-500/20 flex items-center justify-center">
                        <i class="fas fa-user-edit text-2xl text-yellow-400"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">{{ __('Edit User') }}</h2>
                        <p class="text-gray-400 text-sm mt-1">{{ $user->name }}</p>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                
                <!-- User Avatar & Info -->
                <div class="user-avatar-section">
                    <div class="user-avatar-large">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <div class="user-info-text">
                        <h3><i class="fas fa-id-card mr-2 text-purple-400"></i> {{ $user->name }}</h3>
                        <p><i class="fas fa-envelope mr-2"></i> {{ $user->email }}</p>
                        <p class="mt-1"><i class="fas fa-calendar-alt mr-2"></i> {{ __('Member since') }}: {{ $user->created_at->format('d/m/Y') }}</p>
                    </div>
                </div>
                
                <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <!-- Name Field -->
                    <div class="form-group animate-fadeInLeft" style="animation-delay: 0.05s">
                        <label for="name" class="form-label">
                            <i class="fas fa-user"></i>
                            <span>{{ __('Full Name') }}</span>
                            <span class="required">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" 
                               class="form-input" placeholder="{{ __('Enter user name') }}" required>
                        @error('name') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                    </div>
                    
                    <!-- Email Field -->
                    <div class="form-group animate-fadeInLeft" style="animation-delay: 0.1s">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope"></i>
                            <span>{{ __('Email Address') }}</span>
                            <span class="required">*</span>
                        </label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" 
                               class="form-input" placeholder="{{ __('user@example.com') }}" required>
                        @error('email') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                    </div>
                    
                    <!-- Password Section Divider -->
                    <div class="form-divider">
                        <span><i class="fas fa-lock"></i> {{ __('Password Management') }}</span>
                    </div>
                    
                    <!-- Password Field -->
                    <div class="form-group animate-fadeInLeft" style="animation-delay: 0.15s">
                        <label for="password" class="form-label">
                            <i class="fas fa-key"></i>
                            <span>{{ __('New Password') }}</span>
                            <span class="required" style="color: rgba(255,255,255,0.4);">({{ __('optional') }})</span>
                        </label>
                        <input type="password" name="password" id="password" class="form-input" 
                               placeholder="{{ __('Leave blank to keep current password') }}">
                        <div class="password-hint">
                            <i class="fas fa-info-circle"></i>
                            <span>{{ __('Minimum 8 characters') }}</span>
                        </div>
                        @error('password') <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                    </div>
                    
                    <!-- Confirm Password Field -->
                    <div class="form-group animate-fadeInLeft" style="animation-delay: 0.2s">
                        <label for="password_confirmation" class="form-label">
                            <i class="fas fa-check-circle"></i>
                            <span>{{ __('Confirm Password') }}</span>
                        </label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-input" 
                               placeholder="{{ __('Confirm new password') }}">
                    </div>
                    
                    <!-- Role Selection (if admin wants to change role) -->
                    <div class="form-group animate-fadeInLeft" style="animation-delay: 0.25s">
                        <label for="role" class="form-label">
                            <i class="fas fa-tag"></i>
                            <span>{{ __('User Role') }}</span>
                        </label>
                        <select name="role" id="role" class="role-select">
                            <option value="student" {{ $user->hasRole('student') ? 'selected' : '' }}>
                                <i class="fas fa-graduation-cap"></i> {{ __('Student') }}
                            </option>
                            <option value="admin" {{ $user->hasRole('admin') ? 'selected' : '' }}>
                                <i class="fas fa-shield-alt"></i> {{ __('Administrator') }}
                            </option>
                        </select>
                        <div class="password-hint">
                            <i class="fas fa-shield-alt"></i>
                            <span>{{ __('Changing role affects user permissions') }}</span>
                        </div>
                    </div>
                    
                    <!-- Email Verification Status -->
                    <div class="checkbox-wrapper animate-fadeInLeft" style="animation-delay: 0.3s">
                        <input type="checkbox" name="email_verified" id="email_verified" value="1" 
                               {{ $user->email_verified_at ? 'checked' : '' }}>
                        <label for="email_verified">
                            <i class="fas fa-check-circle text-green-400"></i>
                            {{ __('Mark email as verified') }}
                        </label>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-white/10 animate-fadeInUp" style="animation-delay: 0.35s">
                        <a href="{{ route('admin.users.show', $user->id) }}" class="btn-cancel">
                            <i class="fas fa-times"></i> {{ __('Cancel') }}
                        </a>
                        <button type="submit" class="btn-save">
                            <i class="fas fa-save"></i> {{ __('Save Changes') }}
                        </button>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>