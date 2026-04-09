<?php

namespace App\Services\Notifications;

use App\Models\NotificationProvider;
use App\Models\NotificationLog;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EmailService
{
    protected $provider;

    public function __construct()
    {
        $this->provider = NotificationProvider::where('type', 'email')
            ->where('is_active', true)
            ->first();
    }

    public function send($to, $subject, $content, $notificationId = null, $userId = null)
    {
        try {
            Mail::send([], [], function ($message) use ($to, $subject, $content) {
                $message->to($to)
                    ->subject($subject)
                    ->html($content);
            });

            if ($notificationId && $userId) {
                $this->logSuccess($notificationId, $userId, $to, 'email');
            }

            return ['success' => true];

        } catch (\Exception $e) {
            Log::error('Email sending failed: ' . $e->getMessage());
            
            if ($notificationId && $userId) {
                $this->logFailure($notificationId, $userId, $to, 'email', $e->getMessage());
            }

            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function sendBulk($recipients, $subject, $content, $notificationId = null)
    {
        $results = [];
        foreach ($recipients as $recipient) {
            $results[] = $this->send(
                $recipient['email'],
                $subject,
                $content,
                $notificationId,
                $recipient['user_id'] ?? null
            );
        }
        return $results;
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