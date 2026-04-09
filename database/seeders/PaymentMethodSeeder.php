<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentMethod;

class PaymentMethodSeeder extends Seeder
{
    public function run()
    {
        $methods = [
            [
                'name' => 'CMI (Centre Monétique Interbancaire)',
                'code' => 'cmi',
                'is_active' => true,
                'order' => 1,
                'config' => ['merchant_id' => '', 'secret_key' => ''],
            ],
            [
                'name' => 'PayZone',
                'code' => 'payzone',
                'is_active' => true,
                'order' => 2,
                'config' => ['site_id' => '', 'certificate' => ''],
            ],
            [
                'name' => 'Stripe',
                'code' => 'stripe',
                'is_active' => true,
                'order' => 3,
                'config' => ['public_key' => '', 'secret_key' => ''],
            ],
            [
                'name' => 'PayPal',
                'code' => 'paypal',
                'is_active' => false,
                'order' => 4,
                'config' => ['client_id' => '', 'secret' => ''],
            ],
        ];

        foreach ($methods as $method) {
            PaymentMethod::updateOrCreate(
                ['code' => $method['code']],
                $method
            );
        }

        $this->command->info('✅ Méthodes de paiement créées');
    }
}