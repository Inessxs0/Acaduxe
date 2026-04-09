<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyResponse extends Model
{
    use HasFactory;

    protected $table = 'survey_responses';

    protected $fillable = [
        'user_id',
        'question_id',
        'answer_value',
        'answer_text',
        'answer_options',
        'session_id',
    ];

    protected $casts = [
        'answer_options' => 'array',
    ];

    /**
     * Relation avec l'utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec la question
     */
    public function question()
    {
        return $this->belongsTo(SurveyQuestion::class, 'question_id');
    }
}
