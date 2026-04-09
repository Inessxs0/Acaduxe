<x-admin-layout>
    <style>
        .roles-container {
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

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-15px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .animate-fadeInUp { animation: fadeInUp 0.5s ease-out forwards; }
        .animate-fadeInLeft { animation: fadeInLeft 0.4s ease-out forwards; }
        .animate-slideIn { animation: slideIn 0.3s ease-out forwards; }

        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }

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

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: linear-gradient(135deg, rgba(209, 184, 255, 0.919), rgba(38, 0, 119, 0.579));
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
            position: relative;
            overflow: hidden;
            padding: 18px 16px;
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
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            background: rgba(255,255,255,0.05);
            margin-bottom: 10px;
        }

        .stat-number {
            font-size: 28px;
            font-weight: 800;
            background: linear-gradient(135deg, #fff, #e0d4ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.2;
        }

        .stat-label {
            font-size: 11px;
            font-weight: 500;
            color: rgba(255,255,255,0.6);
            margin-top: 4px;
        }

        /* Buttons */
        .btn-create {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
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
            cursor: pointer;
        }

        .btn-create:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(59,130,246,0.3);
        }

        /* Role Card */
        .role-card {
            background: rgba(15, 25, 45, 0.5);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.3s ease;
            margin-bottom: 24px;
        }

        .role-card:hover {
            border-color: rgba(139, 92, 246, 0.3);
        }

        .role-header {
            padding: 16px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .role-header-admin {
            background: linear-gradient(135deg, rgba(239,68,68,0.15), rgba(239,68,68,0.05));
        }

        .role-header-default {
            background: rgba(20, 30, 50, 0.4);
        }

        .role-title {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .role-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            background: rgba(255,255,255,0.05);
        }

        .role-name {
            font-size: 18px;
            font-weight: 700;
            color: #fff;
        }

        .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 40px;
            font-size: 11px;
            font-weight: 600;
            background: rgba(139,92,246,0.15);
            color: #a78bfa;
            border: 1px solid rgba(139,92,246,0.3);
        }

        .btn-delete {
            background: rgba(239,68,68,0.15);
            border: 1px solid rgba(239,68,68,0.3);
            border-radius: 10px;
            padding: 6px 14px;
            font-size: 12px;
            font-weight: 500;
            color: #f87171;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-delete:hover {
            background: rgba(239,68,68,0.3);
            transform: scale(1.02);
        }

        /* Permissions Grid */
        .permissions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }

        .permission-category {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 16px;
            padding: 16px;
            transition: all 0.2s ease;
        }

        .permission-category:hover {
            background: rgba(255,255,255,0.05);
            border-color: rgba(139,92,246,0.3);
        }

        .category-title {
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #a78bfa;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .permission-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 0;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .permission-item:hover {
            transform: translateX(5px);
        }

        .permission-item input {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #8b5cf6;
        }

        .permission-item label {
            font-size: 13px;
            color: rgba(255,255,255,0.7);
            cursor: pointer;
        }

        .permission-item:hover label {
            color: #fff;
        }

        /* Save Button */
        .btn-save {
            background: linear-gradient(135deg, #10b981, #059669);
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-size: 13px;
            font-weight: 600;
            color: white;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16,185,129,0.3);
        }

        /* Modal */
        .modal {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(8px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .modal-content {
            background: rgba(15, 25, 45, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 28px;
            width: 100%;
            max-width: 500px;
            padding: 28px;
            animation: fadeInUp 0.3s ease-out;
        }

        .modal-title {
            font-size: 20px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-input {
            width: 100%;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            color: #fff;
            margin-bottom: 20px;
        }

        .modal-input:focus {
            outline: none;
            border-color: #8b5cf6;
        }

        .permissions-list {
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 16px;
            padding: 16px;
            max-height: 250px;
            overflow-y: auto;
            margin-bottom: 24px;
        }

        .permission-checkbox {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 0;
        }

        .permission-checkbox input {
            width: 18px;
            height: 18px;
            accent-color: #8b5cf6;
        }

        .permission-checkbox label {
            font-size: 13px;
            color: rgba(255,255,255,0.7);
        }

        .modal-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }

        .btn-cancel {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 10px 20px;
            font-size: 13px;
            font-weight: 600;
            color: rgba(255,255,255,0.7);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-cancel:hover {
            background: rgba(255,255,255,0.12);
            color: #fff;
        }

        .hidden {
            display: none !important;
        }
    </style>

    <div class="roles-container">
        
        <!-- Header -->
        <div class="flex flex-wrap justify-between items-center mb-6 animate-fadeInUp gap-4">
            <div class="page-header">
                <h2 class="text-2xl font-bold">{{ __('Roles & Permissions') }}</h2>
                <p class="text-gray-400 text-sm mt-1">{{ __('Manage user roles and access permissions') }}</p>
            </div>
            <button onclick="document.getElementById('createRoleModal').classList.remove('hidden')" class="btn-create">
                <i class="fas fa-plus"></i> {{ __('Create Role') }}
            </button>
        </div>
        
        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card animate-fadeInLeft delay-100">
                <div class="stat-icon"><i class="fas fa-users text-blue-400"></i></div>
                <div class="stat-number">{{ $roles->count() }}</div>
                <div class="stat-label">{{ __('Total Roles') }}</div>
            </div>
            <div class="stat-card animate-fadeInLeft delay-200">
                <div class="stat-icon"><i class="fas fa-user-shield text-purple-400"></i></div>
                <div class="stat-number">{{ $roles->where('name', 'admin')->count() }}</div>
                <div class="stat-label">{{ __('Admin Roles') }}</div>
            </div>
            <div class="stat-card animate-fadeInRight delay-300">
                <div class="stat-icon"><i class="fas fa-tag text-green-400"></i></div>
                <div class="stat-number">{{ $permissions->count() }}</div>
                <div class="stat-label">{{ __('Total Permissions') }}</div>
            </div>
            <div class="stat-card animate-fadeInRight delay-400">
                <div class="stat-icon"><i class="fas fa-chart-line text-yellow-400"></i></div>
                <div class="stat-number">{{ $roles->sum(fn($r) => $r->permissions->count()) }}</div>
                <div class="stat-label">{{ __('Assigned Permissions') }}</div>
            </div>
        </div>
        
        <!-- Roles List -->
        <div class="animate-fadeInUp delay-100">
            @foreach($roles as $role)
            <div class="role-card">
                <div class="role-header {{ $role->name == 'admin' ? 'role-header-admin' : 'role-header-default' }}">
                    <div class="role-title">
                        <div class="role-icon">
                            @if($role->name == 'admin')
                                <i class="fas fa-shield-alt text-red-400"></i>
                            @else
                                <i class="fas fa-user-tag text-purple-400"></i>
                            @endif
                        </div>
                        <div>
                            <span class="role-name">{{ ucfirst($role->name) }}</span>
                            @if($role->name == 'admin')
                                <span class="role-badge ml-3"><i class="fas fa-crown"></i> {{ __('Super Admin') }}</span>
                            @endif
                        </div>
                    </div>
                    @if($role->name != 'admin')
                    <form action="{{ route('admin.security.roles.delete', $role->id) }}" method="POST" onsubmit="return confirm('{{ __('Delete this role?') }}')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete">
                            <i class="fas fa-trash-alt"></i> {{ __('Delete') }}
                        </button>
                    </form>
                    @endif
                </div>
                <div class="p-5">
                    <form method="POST" action="{{ route('admin.security.roles.update', $role->id) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="permissions-grid">
                            @foreach($permissions->groupBy(function($item) {
                                return explode(' ', $item->name)[0] ?? 'other';
                            }) as $category => $perms)
                                <div class="permission-category">
                                    <div class="category-title">
                                        <i class="fas 
                                            {{ $category == 'manage' ? 'fa-cogs' : '' }}
                                            {{ $category == 'view' ? 'fa-eye' : '' }}
                                            {{ $category == 'create' ? 'fa-plus-circle' : '' }}
                                            {{ $category == 'edit' ? 'fa-edit' : '' }}
                                            {{ $category == 'delete' ? 'fa-trash-alt' : '' }}
                                            {{ $category == 'export' ? 'fa-download' : '' }}
                                            {{ $category == 'send' ? 'fa-paper-plane' : '' }}
                                            {{ $category == 'other' ? 'fa-tag' : '' }}"></i>
                                        {{ ucfirst($category) }}
                                    </div>
                                    @foreach($perms as $perm)
                                        <div class="permission-item">
                                            <input type="checkbox" name="permissions[]" value="{{ $perm->name }}" 
                                                id="perm_{{ $role->id }}_{{ $perm->id }}"
                                                {{ $role->hasPermissionTo($perm->name) ? 'checked' : '' }}>
                                            <label for="perm_{{ $role->id }}_{{ $perm->id }}">
                                                {{ ucfirst(str_replace($category . ' ', '', $perm->name)) }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="mt-4 flex justify-end">
                            <button type="submit" class="btn-save">
                                <i class="fas fa-save"></i> {{ __('Save Permissions') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        
    </div>

    <!-- Modal Création Rôle -->
    <div id="createRoleModal" class="modal hidden">
        <div class="modal-content">
            <div class="modal-title">
                <i class="fas fa-plus-circle text-purple-400"></i>
                {{ __('Create New Role') }}
            </div>
            <form method="POST" action="{{ route('admin.security.roles.store') }}">
                @csrf
                <input type="text" name="name" required class="modal-input" placeholder="{{ __('Role name (e.g., editor, viewer)') }}">
                
                <div class="permissions-list">
                    <div class="category-title mb-3">
                        <i class="fas fa-key"></i> {{ __('Select Permissions') }}
                    </div>
                    @foreach($permissions as $permission)
                        <div class="permission-checkbox">
                            <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" id="new_perm_{{ $permission->id }}">
                            <label for="new_perm_{{ $permission->id }}">{{ $permission->name }}</label>
                        </div>
                    @endforeach
                </div>
                
                <div class="modal-buttons">
                    <button type="button" onclick="document.getElementById('createRoleModal').classList.add('hidden')" class="btn-cancel">
                        <i class="fas fa-times"></i> {{ __('Cancel') }}
                    </button>
                    <button type="submit" class="btn-save">
                        <i class="fas fa-check"></i> {{ __('Create Role') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Close modal when clicking outside
        document.getElementById('createRoleModal').addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.add('hidden');
            }
        });
    </script>
</x-admin-layout>