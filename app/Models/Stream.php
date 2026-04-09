<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stream extends Model
{
    use HasFactory;

    protected $fillable = [
        'grade_id',
        'name',
        'name_ar',
        'name_fr',
        'code',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Une filière appartient à un niveau
     */
    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    /**
     * Une filière a plusieurs matières (relation many-to-many)
     */
    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'stream_subject')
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