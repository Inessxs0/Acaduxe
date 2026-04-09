<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'type', 'value', 'min_order_amount',
        'max_uses', 'used_count', 'starts_at', 'expires_at', 'is_active'
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function isValid()
    {
        $now = now();
        
        $valid = $this->is_active &&
                 (!$this->starts_at || $this->starts_at <= $now) &&
                 (!$this->expires_at || $this->expires_at >= $now) &&
                 (!$this->max_uses || $this->used_count < $this->max_uses);
        
        return $valid;
    }

    public function calculateDiscount($amount)
    {
        if ($this->type == 'percentage') {
            $discount = $amount * ($this->value / 100);
        } else {
            $discount = $this->value;
        }
        
        if ($this->min_order_amount && $amount < $this->min_order_amount) {
            return 0;
        }
        
        return min($discount, $amount);
    }
}