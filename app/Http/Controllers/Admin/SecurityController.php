<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class SecurityController extends Controller
{
    // =============================================
    // DASHBOARD SECURITY
    // =============================================
    
    public function index()
    {
        $stats = [
            'total_admins' => User::role('admin')->count(),
            'two_factor_enabled' => User::role('admin')->where('two_factor_enabled', true)->count(),
            'total_audit_logs' => AuditLog::count(),
            'recent_audit_logs' => AuditLog::count(),
        ];
        
        $recentLogs = AuditLog::with('user')->latest()->limit(10)->get();
        
        return view('admin.security.index', compact('stats', 'recentLogs'));
    }
    
    // =============================================
    // 2FA MANAGEMENT
    // =============================================
    
    public function twoFactorSetup()
    {
        $user = auth()->user();
        
        if (!$user->two_factor_enabled) {
            $secret = $user->enableTwoFactor();
            $qrCode = $user->getTwoFactorQrCode();
            
            return view('admin.security.2fa-setup', compact('secret', 'qrCode'));
        }
        
        return redirect()->route('admin.security.index')->with('info', '2FA déjà activé.');
    }
    
    public function twoFactorVerify(Request $request)
    {
        $request->validate(['code' => 'required|string|size:6']);
        
        $user = auth()->user();
        
        if ($user->verifyTwoFactor($request->code)) {
            session(['2fa_verified' => true]);
            $user->update(['two_factor_confirmed_at' => now()]);
            
            AuditLog::log('2FA_VERIFIED', null, null, ['ip' => request()->ip()]);
            
            return redirect()->route('admin.dashboard')->with('success', '2FA vérifié avec succès.');
        }
        
        return back()->with('error', 'Code 2FA invalide.');
    }
    
    public function twoFactorDisable(Request $request)
    {
        $request->validate(['code' => 'required|string|size:6']);
        
        $user = auth()->user();
        
        if ($user->verifyTwoFactor($request->code)) {
            $user->disableTwoFactor();
            session()->forget('2fa_verified');
            
            AuditLog::log('2FA_DISABLED');
            
            return redirect()->route('admin.security.index')->with('success', '2FA désactivé.');
        }
        
        return back()->with('error', 'Code 2FA invalide.');
    }
    
    // =============================================
    // IP ALLOWLIST
    // =============================================
    
    public function ipAllowlist()
    {
        $allowedIps = setting('allowed_ips', []);
        return view('admin.security.ip-allowlist', compact('allowedIps'));
    }
    
    public function ipAllowlistUpdate(Request $request)
    {
        $request->validate([
            'ips' => 'nullable|string',
        ]);
        
        $ips = array_filter(array_map('trim', explode("\n", $request->ips)));
        
        foreach ($ips as $ip) {
            if (!filter_var($ip, FILTER_VALIDATE_IP)) {
                return back()->with('error', "IP invalide : $ip");
            }
        }
        
        setting(['allowed_ips' => $ips]);
        
        AuditLog::log('IP_ALLOWLIST_UPDATED', null, $ips);
        
        return back()->with('success', 'Liste IP mise à jour.');
    }
    
    // =============================================
    // RÔLES ET PERMISSIONS
    // =============================================
    
    public function roles()
    {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();  // ← Important: récupérer toutes les permissions
        
        return view('admin.security.roles', compact('roles', 'permissions'));
    }
    
    public function rolesStore(Request $request)
    {
        $request->validate(['name' => 'required|string|unique:roles,name']);
        
        $role = Role::create(['name' => $request->name]);
        
        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }
        
        AuditLog::log('ROLE_CREATED', null, ['name' => $request->name, 'permissions' => $request->permissions]);
        
        return back()->with('success', 'Rôle créé.');
    }
    
    public function rolesUpdate(Request $request, $id)
    {
        $role = Role::findOrFail($id);
        $role->syncPermissions($request->permissions ?? []);
        
        AuditLog::log('ROLE_UPDATED', null, ['id' => $id, 'permissions' => $request->permissions]);
        
        return back()->with('success', 'Permissions mises à jour.');
    }
    
    public function rolesDelete($id)
    {
        $role = Role::findOrFail($id);
        
        if ($role->name === 'admin') {
            return back()->with('error', 'Le rôle admin ne peut pas être supprimé.');
        }
        
        AuditLog::log('ROLE_DELETED', ['name' => $role->name], null);
        $role->delete();
        
        return back()->with('success', 'Rôle supprimé.');
    }
    
    // =============================================
    // AUDIT LOGS
    // =============================================
    
    public function auditLogs(Request $request)
    {
        $query = AuditLog::with('user');
        
        if ($request->filled('action')) {
            $query->where('action', 'like', "%{$request->action}%");
        }
        
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $logs = $query->latest()->paginate(30);
        $users = User::role('admin')->get();
        
        return view('admin.security.audit-logs', compact('logs', 'users'));
    }
    
    public function auditLogShow($id)
    {
        $log = AuditLog::with('user')->findOrFail($id);
        return view('admin.security.audit-log-show', compact('log'));
    }
    
    // =============================================
    // SESSION MANAGEMENT
    // =============================================
    
    public function sessionSettings()
    {
        $sessionLifetime = config('session.lifetime');
        return view('admin.security.session', compact('sessionLifetime'));
    }
    
    public function sessionSettingsUpdate(Request $request)
    {
        $request->validate(['lifetime' => 'required|integer|min:1|max:1440']);
        
        $this->updateEnv('SESSION_LIFETIME', $request->lifetime);
        
        AuditLog::log('SESSION_SETTINGS_UPDATED', null, ['lifetime' => $request->lifetime]);
        
        return back()->with('success', 'Paramètres de session mis à jour.');
    }
    
    protected function updateEnv($key, $value)
    {
        $path = base_path('.env');
        
        if (file_exists($path)) {
            file_put_contents($path, preg_replace(
                "/{$key}=.*/",
                "{$key}={$value}",
                file_get_contents($path)
            ));
        }
    }
    
    // =============================================
    // LOGIN ATTEMPTS (via throttle)
    // =============================================
    
    public function loginAttempts()
    {
        $loginAttempts = cache()->get('login_attempts', []);
        return view('admin.security.login-attempts', compact('loginAttempts'));
    }

    public function twoFactorVerifyForm()
    {
        return view('admin.security.2fa-verify-form');
    }
}



