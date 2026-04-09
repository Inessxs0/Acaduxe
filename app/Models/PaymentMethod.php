<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'is_active',
        'config',
        'order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'config' => 'array',
        'order' => 'integer',
    ];

    /**
     * Relation avec les transactions
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'payment_method', 'code');
    }

    /**
     * Vérifier si la méthode de paiement est active
     */
    public function isActive()
    {
        return $this->is_active;
    }

    /**
     * Obtenir la configuration
     */
    public function getConfig($key = null)
    {
        if ($key) {
            return $this->config[$key] ?? null;
        }
        return $this->config;
    }
}