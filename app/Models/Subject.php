<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_ar',
        'name_fr',
        'code',
        'coefficient',
        'is_active',
    ];

    protected $casts = [
        'coefficient' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Une matière appartient à plusieurs filières
     */
    public function streams()
    {
        return $this->belongsToMany(Stream::class, 'stream_subject')
                    ->withTimestamps();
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