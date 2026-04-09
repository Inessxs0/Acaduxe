<?php

namespace App\Services\Notifications;

use App\Models\NotificationProvider;
use App\Models\NotificationLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SMSService
{
    protected $provider;

    public function __construct()
    {
        $this->provider = NotificationProvider::where('type', 'sms')
            ->where('is_active', true)
            ->first();
    }

    public function send($to, $message, $notificationId = null, $userId = null)
    {
        if (!$this->provider) {
            Log::warning('No SMS provider configured');
            return ['success' => false, 'error' => 'No SMS provider'];
        }

        try {
            $config = $this->provider->config;
            
            // Exemple avec un provider générique (à adapter selon votre provider)
            $response = Http::post($config['api_url'] ?? '', [
                'api_key' => $config['api_key'] ?? '',
                'to' => $to,
                'message' => $message,
            ]);

            if ($response->successful()) {
                if ($notificationId && $userId) {
                    $this->logSuccess($notificationId, $userId, $to, 'sms');
                }
                return ['success' => true];
            }

            throw new \Exception($response->body());

        } catch (\Exception $e) {
            Log::error('SMS sending failed: ' . $e->getMessage());
            
            if ($notificationId && $userId) {
                $this->logFailure($notificationId, $userId, $to, 'sms', $e->getMessage());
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