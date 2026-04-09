<?php

namespace App\Services;

use App\Models\SurveyQuestion;
use App\Models\SurveyResponse;
use Illuminate\Support\Facades\Auth;

class RecommendationService
{
    /**
     * Analyser les notes de l'étudiant
     */
    public function analyzeGrades($subjects)
    {
        $strengths = [];
        $weaknesses = [];
        $totalScore = 0;
        
        foreach ($subjects as $subject) {
            $score = floatval($subject['score']);
            $totalScore += $score;
            
            if ($score >= 15) {
                $strengths[] = $subject['name'];
            } elseif ($score <= 10) {
                $weaknesses[] = $subject['name'];
            }
        }
        
        $averageScore = count($subjects) > 0 ? round($totalScore / count($subjects), 2) : 0;
        
        return [
            'strengths' => $strengths,
            'weaknesses' => $weaknesses,
            'average_score' => $averageScore,
            'subjects_count' => count($subjects),
        ];
    }

    /**
     * Analyser les réponses du questionnaire de personnalité
     */
    public function analyzeSurvey($responses)
    {
        $scores = [];
        
        foreach ($responses as $response) {
            $category = $response->question->category;
            $subcategory = $response->question->subcategory;
            
            if (!isset($scores[$category])) {
                $scores[$category] = [];
            }
            if (!isset($scores[$category][$subcategory])) {
                $scores[$category][$subcategory] = ['total' => 0, 'count' => 0];
            }
            
            $scores[$category][$subcategory]['total'] += $response->answer_value;
            $scores[$category][$subcategory]['count']++;
        }
        
        // Calculer les moyennes
        $result = [];
        foreach ($scores as $category => $subcategories) {
            $result[$category] = [];
            foreach ($subcategories as $subcategory => $data) {
                $result[$category][$subcategory] = round($data['total'] / $data['count'], 2);
            }
        }
        
        return $result;
    }

    /**
     * Générer les recommandations de carrières
     */
    public function generateCareerRecommendations($gradesAnalysis, $personalityScores)
    {
        $careers = [];
        $paths = [];
        
        // Matrice de compatibilité (simplifiée)
        // Basée sur les résultats RIASEC et les points forts académiques
        
        $interestScores = $personalityScores['interest'] ?? [];
        
        // Métiers par type RIASEC
        $careersByType = [
            'realistic' => [
                'Ingénieur mécanique', 'Technicien informatique', 'Architecte', 
                'Pilote', 'Chauffeur poids lourd', 'Agriculteur', 'Électricien'
            ],
            'investigative' => [
                'Médecin', 'Pharmacien', 'Chercheur scientifique', 'Biologiste',
                'Data scientist', 'Psychologue', 'Vétérinaire', 'Dentiste'
            ],
            'artistic' => [
                'Designer graphique', 'Architecte d\'intérieur', 'Musicien',
                'Photographe', 'Écrivain', 'Acteur', 'Styliste', 'Chef cuisinier'
            ],
            'social' => [
                'Enseignant', 'Médecin', 'Infirmier', 'Psychologue',
                'Assistant social', 'Coach sportif', 'Conseiller d\'orientation'
            ],
            'enterprising' => [
                'Entrepreneur', 'Manager', 'Commercial', 'Avocat',
                'Chef de projet', 'Directeur marketing', 'Consultant'
            ],
            'conventional' => [
                'Comptable', 'Administratif', 'Secrétaire de direction',
                'Analyste financier', 'Gestionnaire de paie', 'Logisticien'
            ],
        ];
        
        // Trouver le type RIASEC dominant
        $dominantType = null;
        $maxScore = 0;
        
        foreach ($interestScores as $type => $score) {
            if ($score > $maxScore) {
                $maxScore = $score;
                $dominantType = $type;
            }
        }
        
        // Ajouter les métiers correspondants
        if ($dominantType && isset($careersByType[$dominantType])) {
            $careers = array_merge($careers, $careersByType[$dominantType]);
        }
        
        // Ajouter des métiers basés sur les points forts académiques
        $strengths = $gradesAnalysis['strengths'];
        foreach ($strengths as $strength) {
            if (str_contains($strength, 'Math') || str_contains($strength, 'math')) {
                $careers[] = 'Ingénieur';
                $careers[] = 'Data scientist';
                $paths[] = 'Classes préparatoires scientifiques';
            }
            if (str_contains($strength, 'Physique') || str_contains($strength, 'Chimie')) {
                $careers[] = 'Ingénieur chimiste';
                $careers[] = 'Chercheur en physique';
                $paths[] = 'Faculté des sciences';
            }
            if (str_contains($strength, 'SVT') || str_contains($strength, 'vie') || str_contains($strength, 'terre')) {
                $careers[] = 'Médecin';
                $careers[] = 'Biologiste';
                $paths[] = 'Faculté de médecine';
            }
            if (str_contains($strength, 'Français') || str_contains($strength, 'français')) {
                $careers[] = 'Enseignant de français';
                $careers[] = 'Journaliste';
                $paths[] = 'Faculté des lettres';
            }
            if (str_contains($strength, 'Anglais') || str_contains($strength, 'anglais')) {
                $careers[] = 'Traducteur';
                $careers[] = 'Relations internationales';
                $paths[] = 'École de commerce';
            }
        }
        
        // Supprimer les doublons
        $careers = array_unique($careers);
        $paths = array_unique($paths);
        
        // Limiter le nombre
        $careers = array_slice($careers, 0, 8);
        $paths = array_slice($paths, 0, 5);
        
        return [
            'careers' => array_values($careers),
            'paths' => array_values($paths),
        ];
    }

    /**
     * Générer le plan d'amélioration
     */
    public function generateImprovementRoadmap($weaknesses, $averageScore)
    {
        $roadmap = [];
        
        if ($averageScore < 12) {
            $roadmap[] = '📚 Revoir régulièrement tes cours et faire des fiches de révision';
            $roadmap[] = '⏰ Établir un planning de travail hebdomadaire';
            $roadmap[] = '🤝 Travailler en groupe pour mieux comprendre les concepts difficiles';
        }
        
        foreach ($weaknesses as $weakness) {
            if (str_contains($weakness, 'Math') || str_contains($weakness, 'math')) {
                $roadmap[] = '🧮 Faire des exercices de mathématiques chaque jour (10-15 minutes)';
                $roadmap[] = '📖 Utiliser des applications comme Khan Academy pour progresser';
            }
            if (str_contains($weakness, 'Français') || str_contains($weakness, 'français')) {
                $roadmap[] = '📝 Lire un livre par mois pour enrichir ton vocabulaire';
                $roadmap[] = '✍️ Écrire des résumés de cours pour améliorer ton expression';
            }
            if (str_contains($weakness, 'Anglais') || str_contains($weakness, 'anglais')) {
                $roadmap[] = '🎬 Regarder des films/séries en version originale sous-titrée';
                $roadmap[] = '🎧 Écouter des podcasts en anglais (10 min/jour)';
            }
        }
        
        if (empty($roadmap)) {
            $roadmap[] = '🎯 Continue à maintenir ton bon niveau scolaire';
            $roadmap[] = '🔍 Explore les métiers recommandés via des stages ou interviews';
            $roadmap[] = '📈 Participe à des activités extrascolaires pour développer tes compétences';
        }
        
        return $roadmap;
    }
}