<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\NotificationTemplate;
use App\Models\NotificationProvider;
use App\Models\NotificationLog;
use App\Models\User;
use App\Services\Notifications\EmailService;
use App\Services\Notifications\SMSService;
use App\Services\Notifications\PushService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    protected $emailService;
    protected $smsService;
    protected $pushService;

    public function __construct(
        EmailService $emailService,
        SMSService $smsService,
        PushService $pushService
    ) {
        $this->emailService = $emailService;
        $this->smsService = $smsService;
        $this->pushService = $pushService;
    }

    // =============================================
    // DASHBOARD PRINCIPAL
    // =============================================
    
    public function index()
    {
        $notifications = Notification::with('creator')
            ->latest()
            ->paginate(20);
        
        $stats = [
            'total' => Notification::count(),
            'sent' => Notification::where('status', 'sent')->count(),
            'pending' => Notification::where('status', 'pending')->count(),
            'failed' => Notification::where('status', 'failed')->count(),
            'total_delivered' => Notification::sum('total_delivered'),
        ];
        
        return view('admin.notifications.index', compact('notifications', 'stats'));
    }
    
    // =============================================
    // ENVOI DE NOTIFICATIONS
    // =============================================
    
    public function create()
    {
        $templates = NotificationTemplate::where('is_active', true)->get();
        return view('admin.notifications.create', compact('templates'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:email,sms,push,all',
            'target' => 'required|in:all,students,admins,specific',
            'target_users' => 'required_if:target,specific|array',
            'scheduled_at' => 'nullable|date',
        ]);
        
        try {
            $notification = Notification::create([
                'title' => $request->title,
                'message' => $request->message,
                'type' => $request->type,
                'target' => $request->target,
                'target_users' => $request->target == 'specific' ? $request->target_users : null,
                'scheduled_at' => $request->scheduled_at,
                'status' => $request->scheduled_at ? 'pending' : 'processing',
                'created_by' => Auth::id(),
            ]);
            
            if (!$request->scheduled_at) {
                $this->sendNotification($notification);
            }
            
            return redirect()->route('admin.notifications.index')
                ->with('success', 'Notification créée et envoyée avec succès.');
                
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Notification creation failed: ' . $e->getMessage(), [
                'exception' => $e,
            ]);
            
            return redirect()->back()
                ->with('error', 'Erreur lors de la création de la notification : ' . $e->getMessage())
                ->withInput();
        }
    }
    
    public function show($id)
    {
        $notification = Notification::with(['creator', 'logs.user'])->findOrFail($id);
        return view('admin.notifications.show', compact('notification'));
    }
    
    public function destroy($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->delete();
        
        return redirect()->back()->with('success', 'Notification supprimée.');
    }
    
    // =============================================
    // GESTION DES TEMPLATES
    // =============================================
    
    public function templates()
    {
        $templates = NotificationTemplate::paginate(15);
        return view('admin.notifications.templates', compact('templates'));
    }
    
    public function templatesCreate()
    {
        return view('admin.notifications.templates-create');
    }
    
    public function templatesStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:notification_templates,name',
            'subject' => 'nullable|string',
            'content' => 'required|string',
            'content_ar' => 'nullable|string',
            'content_fr' => 'nullable|string',
            'type' => 'required|in:email,sms,push',
        ]);
        
        NotificationTemplate::create($request->all());
        
        return redirect()->route('admin.notifications.templates')
            ->with('success', 'Template créé avec succès.');
    }
    
    public function templatesEdit($id)
    {
        $template = NotificationTemplate::findOrFail($id);
        return view('admin.notifications.templates-edit', compact('template'));
    }
    
    public function templatesUpdate(Request $request, $id)
    {
        $template = NotificationTemplate::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|unique:notification_templates,name,' . $id,
            'subject' => 'nullable|string',
            'content' => 'required|string',
            'content_ar' => 'nullable|string',
            'content_fr' => 'nullable|string',
            'type' => 'required|in:email,sms,push',
        ]);
        
        $template->update($request->all());
        
        return redirect()->route('admin.notifications.templates')
            ->with('success', 'Template mis à jour.');
    }
    
    public function templatesDelete($id)
    {
        $template = NotificationTemplate::findOrFail($id);
        $template->delete();
        
        return redirect()->back()->with('success', 'Template supprimé.');
    }
    
    // =============================================
    // GESTION DES PROVIDERS
    // =============================================
    
    public function providers()
    {
        $providers = NotificationProvider::orderBy('type')->orderBy('order')->get();
        return view('admin.notifications.providers', compact('providers'));
    }
    
    public function providersUpdate(Request $request)
    {
        foreach ($request->providers as $id => $data) {
            $provider = NotificationProvider::find($id);
            if ($provider) {
                $provider->update([
                    'is_active' => isset($data['is_active']),
                    'order' => $data['order'] ?? 0,
                    'config' => $data['config'] ?? $provider->config,
                ]);
            }
        }
        
        return redirect()->back()->with('success', 'Providers mis à jour.');
    }
    
    // =============================================
    // LOGS
    // =============================================
    
    public function logs()
    {
        $logs = NotificationLog::with(['notification', 'user'])
            ->latest()
            ->paginate(30);
        
        return view('admin.notifications.logs', compact('logs'));
    }
    
    // =============================================
    // MÉTHODES PRIVÉES
    // =============================================
    
    protected function sendNotification($notification)
    {
        $notification->markAsProcessing();
        
        // Récupérer les destinataires
        $recipients = $this->getRecipients($notification);
        
        $totalSent = 0;
        $totalDelivered = 0;
        $totalFailed = 0;
        
        foreach ($recipients as $recipient) {
            $result = $this->sendToRecipient($notification, $recipient);
            $totalSent++;
            
            if ($result['success']) {
                $totalDelivered++;
            } else {
                $totalFailed++;
            }
        }
        
        $notification->update([
            'total_sent' => $totalSent,
            'total_delivered' => $totalDelivered,
            'total_failed' => $totalFailed,
        ]);
        
        $notification->markAsSent();
    }
    
    protected function getRecipients($notification)
    {
        $query = User::with('studentProfile')->query();
        
        switch ($notification->target) {
            case 'students':
                $query->role('student');
                break;
            case 'admins':
                $query->role('admin');
                break;
            case 'specific':
                $query->whereIn('id', $notification->target_users ?? []);
                break;
            case 'all':
            default:
                // Tous les utilisateurs
                break;
        }
        
        return $query->get();
    }
    
    protected function sendToRecipient($notification, $user)
    {
        $results = [];
        
        if (in_array($notification->type, ['email', 'all'])) {
            $results[] = $this->emailService->send(
                $user->email,
                $notification->title,
                $notification->message,
                $notification->id,
                $user->id
            );
        }
        
        if (in_array($notification->type, ['sms', 'all'])) {
            $phone = $user->studentProfile?->phone ?? null;
            if ($phone) {
                $results[] = $this->smsService->send(
                    $phone,
                    $notification->message,
                    $notification->id,
                    $user->id
                );
            }
        }

        if (in_array($notification->type, ['push', 'all'])) {
            $deviceToken = $user->studentProfile?->device_token ?? null;
            if ($deviceToken) {
                $results[] = $this->pushService->send(
                    $deviceToken,
                    $notification->title,
                    $notification->message,
                    [],
                    $notification->id,
                    $user->id
                );
            }
        }
        
        // Vérifier si au moins un canal a réussi
        $success = collect($results)->contains(fn($r) => $r['success'] ?? false);
        
        return ['success' => $success];
    }
}