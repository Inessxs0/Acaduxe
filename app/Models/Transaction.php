<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Coupon;
use App\Models\Affiliate;


class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'coupon_id',
        'affiliate_id',
        'transaction_id',
        'amount',
        'discount_amount',
        'final_amount',
        'payment_method',
        'status',
        'payment_details',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'final_amount' => 'decimal:2',
        'payment_details' => 'array',
    ];

    /**
     * Relation avec l'utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec le coupon
     */
    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    /**
     * Relation avec l'affilié
     */
    public function affiliate()
    {
        return $this->belongsTo(Affiliate::class);
    }

    /**
     * Vérifier si la transaction est complétée
     */
    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    /**
     * Vérifier si la transaction est en attente
     */
    public function isPending()
    {
        return $this->status === 'pending';
    }

    /**
     * Vérifier si la transaction a échoué
     */
    public function isFailed()
    {
        return $this->status === 'failed';
    }

    /**
     * Marquer comme complétée
     */
    public function markAsCompleted()
    {
        $this->update(['status' => 'completed']);
        
        // Si un affilié existe, ajouter sa commission
        if ($this->affiliate_id) {
            $affiliate = $this->affiliate;
            $commission = $this->final_amount * ($affiliate->commission_rate / 100);
            $affiliate->addEarnings($commission);
        }
    }

    /**
     * Marquer comme échouée
     */
    public function markAsFailed()
    {
        $this->update(['status' => 'failed']);
    }

    /**
     * Marquer comme remboursée
     */
    public function markAsRefunded()
    {
        $this->update(['status' => 'refunded']);
    }
}