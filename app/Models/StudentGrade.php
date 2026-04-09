<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentGrade extends Model
{
    use HasFactory;

    /**
     * Le nom de la table associée au modèle.
     */
    protected $table = 'student_grades';

    /**
     * Les attributs qui sont assignables en masse.
     */
    protected $fillable = [
        'user_id',
        'subject_id',
        'stream_id',
        'score',
        'semester',
        'academic_year',
    ];

    /**
     * Les attributs qui doivent être castés.
     */
    protected $casts = [
        'score' => 'decimal:2',
        'semester' => 'integer',
    ];

    /**
     * Relation avec l'utilisateur (l'étudiant)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec la matière
     */
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Relation avec la filière
     */
    public function stream()
    {
        return $this->belongsTo(Stream::class);
    }
}