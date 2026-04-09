<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_ar',
        'name_fr',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Une classe (niveau) a plusieurs filières
     */
    public function streams()
    {
        return $this->hasMany(Stream::class);
    }

    /**
     * Récupérer le nom traduit selon la langue
     */
    public function getTranslatedNameAttribute()
    {
        $locale = app()->getLocale();
        return match($locale) {
            'ar' => $this->name_ar ?? $this->name,
            'fr' => $this->name_fr ?? $this->name,
            default => $this->name,
        };
    }
}