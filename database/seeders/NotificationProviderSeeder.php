<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\NotificationProvider;

class NotificationProviderSeeder extends Seeder
{
    public function run()
    {
        $providers = [
            // Email providers
            ['name' => 'SMTP (Mailgun)', 'code' => 'mailgun', 'type' => 'email', 'order' => 1, 'config' => ['api_key' => '', 'secret_key' => '', 'from_email' => 'noreply@acaduxe.com']],
            ['name' => 'SMTP (SendGrid)', 'code' => 'sendgrid', 'type' => 'email', 'order' => 2, 'config' => ['api_key' => '', 'secret_key' => '', 'from_email' => 'noreply@acaduxe.com']],
            
            // SMS providers
            ['name' => 'Twilio', 'code' => 'twilio', 'type' => 'sms', 'order' => 1, 'config' => ['api_url' => 'https://api.twilio.com', 'api_key' => '', 'sender_name' => 'Acaduxe']],
            ['name' => 'MessageBird', 'code' => 'messagebird', 'type' => 'sms', 'order' => 2, 'config' => ['api_url' => 'https://api.messagebird.com', 'api_key' => '', 'sender_name' => 'Acaduxe']],
            
            // Push providers
            ['name' => 'Firebase Cloud Messaging', 'code' => 'fcm', 'type' => 'push', 'order' => 1, 'config' => ['server_key' => '', 'sender_id' => '']],
            ['name' => 'OneSignal', 'code' => 'onesignal', 'type' => 'push', 'order' => 2, 'config' => ['app_id' => '', 'api_key' => '']],
        ];

        foreach ($providers as $provider) {
            NotificationProvider::updateOrCreate(
                ['code' => $provider['code']],
                $provider
            );
        }

        $this->command->info('✅ Notification providers seeded successfully!');
    }
}