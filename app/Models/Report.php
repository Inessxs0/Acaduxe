<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'title',
        'strengths',
        'weaknesses',
        'personality_profile',
        'interest_profile',
        'recommended_paths',
        'recommended_careers',
        'ai_explanation',
        'improvement_roadmap',
        'pdf_path',
        'status',
    ];

    protected $casts = [
        'strengths' => 'array',
        'weaknesses' => 'array',
        'personality_profile' => 'array',
        'interest_profile' => 'array',
        'recommended_paths' => 'array',
        'recommended_careers' => 'array',
        'improvement_roadmap' => 'array',
    ];

    /**
     * Convert a stored value to an array if possible.
     */
    protected function castToArray($value): array
    {
        if (is_array($value)) {
            return $value;
        }

        if (is_null($value)) {
            return [];
        }

        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (is_array($decoded)) {
                return $decoded;
            }

            return [$value];
        }

        return [];
    }

    public function getStrengthsAttribute($value): array
    {
        return $this->castToArray($value);
    }

    public function getWeaknessesAttribute($value): array
    {
        return $this->castToArray($value);
    }

    public function getPersonalityProfileAttribute($value): array
    {
        return $this->castToArray($value);
    }

    public function getInterestProfileAttribute($value): array
    {
        return $this->castToArray($value);
    }

    public function getRecommendedPathsAttribute($value): array
    {
        return $this->castToArray($value);
    }

    public function getRecommendedCareersAttribute($value): array
    {
        return $this->castToArray($value);
    }

    public function getImprovementRoadmapAttribute($value): array
    {
        return $this->castToArray($value);
    }

    /**
     * Relation avec l'utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Vérifier si le rapport est terminé
     */
    public function isCompleted()
    {
        return $this->status === 'completed';
    }
}