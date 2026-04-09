<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyQuestion extends Model
{
    use HasFactory;

    protected $table = 'survey_questions';

    protected $fillable = [
        'question',
        'question_ar',
        'question_fr',
        'category',
        'subcategory',
        'weight',
        'type',
        'options',
        'order',
        'is_active',
    ];

    protected $casts = [
        'options' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Une question a plusieurs réponses
     */
    public function responses()
    {
        return $this->hasMany(SurveyResponse::class, 'question_id');
    }

    /**
     * Récupérer la question traduite selon la langue
     */
    public function getTranslatedQuestionAttribute()
    {
        $locale = app()->getLocale();
        return match($locale) {
            'ar' => $this->question_ar ?? $this->question,
            'fr' => $this->question_fr ?? $this->question,
            default => $this->question,
        };
    }
}