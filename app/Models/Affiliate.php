<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Affiliate extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'affiliate_code',
        'commission_rate',
        'total_earnings',
        'withdrawn_amount',
        'is_active',
    ];

    protected $casts = [
        'commission_rate' => 'decimal:2',
        'total_earnings' => 'decimal:2',
        'withdrawn_amount' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Relation avec l'utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec les transactions
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Calculer les gains disponibles (total - retiré)
     */
    public function getAvailableEarningsAttribute()
    {
        return $this->total_earnings - $this->withdrawn_amount;
    }

    /**
     * Générer un lien d'affiliation unique
     */
    public function getAffiliateLinkAttribute()
    {
        return url('/?ref=' . $this->affiliate_code);
    }

    /**
     * Ajouter des gains
     */
    public function addEarnings($amount)
    {
        $this->increment('total_earnings', $amount);
    }

    /**
     * Marquer un retrait
     */
    public function withdraw($amount)
    {
        if ($this->available_earnings >= $amount) {
            $this->increment('withdrawn_amount', $amount);
            return true;
        }
        return false;
    }
}