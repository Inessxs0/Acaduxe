<?php

namespace App\Services\Notifications;

use App\Models\NotificationProvider;
use App\Models\NotificationLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PushService
{
    protected $provider;

    public function __construct()
    {
        $this->provider = NotificationProvider::where('type', 'push')
            ->where('is_active', true)
            ->first();
    }

    public function send($deviceToken, $title, $message, $data = [], $notificationId = null, $userId = null)
    {
        if (!$this->provider) {
            Log::warning('No Push notification provider configured');
            return ['success' => false, 'error' => 'No push provider'];
        }

        try {
            $config = $this->provider->config;
            
            // Exemple pour Firebase Cloud Messaging
            $response = Http::withHeaders([
                'Authorization' => 'key=' . ($config['server_key'] ?? ''),
                'Content-Type' => 'application/json',
            ])->post('https://fcm.googleapis.com/fcm/send', [
                'to' => $deviceToken,
                'notification' => [
                    'title' => $title,
                    'body' => $message,
                ],
                'data' => $data,
            ]);

            if ($response->successful()) {
                if ($notificationId && $userId) {
                    $this->logSuccess($notificationId, $userId, $deviceToken, 'push');
                }
                return ['success' => true];
            }

            throw new \Exception($response->body());

        } catch (\Exception $e) {
            Log::error('Push notification failed: ' . $e->getMessage());
            
            if ($notificationId && $userId) {
                $this->logFailure($notificationId, $userId, $deviceToken, 'push', $e->getMessage());
            }

            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    protected function logSuccess($notificationId, $userId, $recipient, $channel)
    {
        NotificationLog::create([
            'notification_id' => $notificationId,
            'user_id' => $userId,
            'channel' => $channel,
            'recipient' => $recipient,
            'status' => 'delivered',
            'delivered_at' => now(),
        ]);
    }

    protected function logFailure($notificationId, $userId, $recipient, $channel, $error)
    {
        NotificationLog::create([
            'notification_id' => $notificationId,
            'user_id' => $userId,
            'channel' => $channel,
            'recipient' => $recipient,
            'status' => 'failed',
            'error_message' => $error,
        ]);
    }
}