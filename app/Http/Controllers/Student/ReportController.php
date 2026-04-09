<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\SurveyQuestion;
use App\Models\SurveyResponse;
use App\Jobs\GenerateReportJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * Lancer la génération du rapport
     */
    public function generate()
    {
        // ✅ CORRECTION : Vérifier que le questionnaire a été complété (sans session_id)
        $totalQuestions = SurveyQuestion::where('is_active', true)->count();
        $userResponses = SurveyResponse::where('user_id', Auth::id())->count();
        $hasSurvey = ($totalQuestions > 0 && $userResponses >= $totalQuestions);
        
        if (!$hasSurvey) {
            return redirect()->route('student.survey.start')
                ->with('error', 'Veuillez compléter le questionnaire d\'abord.');
        }
        
        $gradeLevel = session('selected_grade_level');
        $streamId = session('selected_stream');

        if (!$gradeLevel || !$streamId) {
            return redirect()->route('student.dashboard')
                ->with('error', 'Impossible de générer le rapport : aucune information académique trouvée.');
        }

        // ✅ Récupérer les réponses du survey
        $responses = SurveyResponse::where('user_id', Auth::id())
            ->with('question')
            ->get();

        // ✅ Vérifier si un rapport completed existe déjà
        $existingReport = Report::where('user_id', Auth::id())
            ->where('status', 'completed')
            ->latest()
            ->first();
        
        if ($existingReport) {
            return redirect()->route('student.report.show', $existingReport->id);
        }

        // ✅ Vérifier s'il y a un rapport en attente
        $pendingReport = Report::where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'processing'])
            ->latest()
            ->first();
        
        if ($pendingReport) {
            return redirect()->route('student.report.pending', $pendingReport->id);
        }

        // ✅ Créer un nouveau rapport
        $report = Report::create([
            'user_id' => Auth::id(),
            'title' => "Rapport d'orientation - " . now()->format('d/m/Y'),
            'status' => 'pending',
        ]);

        // ✅ Lancer la génération (synchrone pour l'instant, sans queue)
        // Pour tester, on va générer directement sans queue
        $this->generateReportSync($report->id, Auth::id(), $responses, $gradeLevel, $streamId);

        return redirect()->route('student.report.show', $report->id);
    }
    
    /**
     * Génération synchrone du rapport (sans queue)
     */
    private function generateReportSync($reportId, $userId, $responses, $gradeLevel, $streamId)
    {
        $report = Report::findOrFail($reportId);
        $report->update(['status' => 'processing']);
        
        // Calculer les scores du survey
        $scores = $this->calculateScores($responses);
        
        // Récupérer les notes
        $subjects = session('subjects_grades', []);
        $averageScore = 0;
        if (count($subjects) > 0) {
            $total = 0;
            foreach ($subjects as $subject) {
                $total += floatval($subject['score']);
            }
            $averageScore = round($total / count($subjects), 2);
        }
        
        // Générer le contenu du rapport
        $reportContent = $this->generateReportContent($scores, $averageScore);
        
        // Mettre à jour le rapport
        $report->update([
            'status' => 'completed',
            'personality_profile' => $scores['personality'] ?? [],
            'interest_profile' => $scores['interests'] ?? [],
            'recommended_careers' => $reportContent['careers'] ?? [],
            'ai_explanation' => $reportContent['explanation'] ?? '',
            'strengths' => $reportContent['strengths'] ?? [],
            'weaknesses' => $reportContent['weaknesses'] ?? [],
        ]);
        
        return $report;
    }
    
    /**
     * Calculer les scores par catégorie
     */
    private function calculateScores($responses)
    {
        $scores = [
            'personality' => [
                'openness' => 0,
                'conscientiousness' => 0,
                'extraversion' => 0,
                'agreeableness' => 0,
                'neuroticism' => 0,
            ],
            'interests' => [
                'realistic' => 0,
                'investigative' => 0,
                'artistic' => 0,
                'social' => 0,
                'enterprising' => 0,
                'conventional' => 0,
            ]
        ];
        
        $counts = [
            'personality' => [
                'openness' => 0,
                'conscientiousness' => 0,
                'extraversion' => 0,
                'agreeableness' => 0,
                'neuroticism' => 0,
            ],
            'interests' => [
                'realistic' => 0,
                'investigative' => 0,
                'artistic' => 0,
                'social' => 0,
                'enterprising' => 0,
                'conventional' => 0,
            ]
        ];
        
        foreach ($responses as $response) {
            $category = $response->question->category ?? 'personality';
            $subcategory = $response->question->subcategory ?? '';
            
            if ($category == 'personality' && isset($scores['personality'][$subcategory])) {
                $scores['personality'][$subcategory] += $response->answer_value;
                $counts['personality'][$subcategory]++;
            } elseif ($category == 'interests' && isset($scores['interests'][$subcategory])) {
                $scores['interests'][$subcategory] += $response->answer_value;
                $counts['interests'][$subcategory]++;
            }
        }
        
        // Calculer les moyennes
        foreach ($scores['personality'] as $key => $value) {
            if ($counts['personality'][$key] > 0) {
                $scores['personality'][$key] = round($value / $counts['personality'][$key], 2);
            }
        }
        
        foreach ($scores['interests'] as $key => $value) {
            if ($counts['interests'][$key] > 0) {
                $scores['interests'][$key] = round($value / $counts['interests'][$key], 2);
            }
        }
        
        return $scores;
    }
    
    /**
     * Générer le contenu du rapport
     */
    private function generateReportContent($scores, $averageScore)
    {
        // Trouver le type de personnalité dominant
        $personalityType = array_keys($scores['personality'], max($scores['personality']))[0] ?? 'balanced';
        
        // Trouver le centre d'intérêt dominant
        $interestType = array_keys($scores['interests'], max($scores['interests']))[0] ?? 'balanced';
        
        // Mapping des types vers des carrières
        $careerMapping = [
            'openness' => ['Architecte', 'Designer', 'Artiste', 'Développeur créatif'],
            'conscientiousness' => ['Comptable', 'Auditeur', 'Chef de projet', 'Administrateur'],
            'extraversion' => ['Commercial', 'Marketing', 'Relations publiques', 'Ventes'],
            'agreeableness' => ['Enseignant', 'Psychologue', 'Médecin', 'Travailleur social'],
            'neuroticism' => ['Artiste', 'Écrivain', 'Musicien', 'Thérapeute'],
            'realistic' => ['Ingénieur', 'Technicien', 'Architecte', 'Artisan'],
            'investigative' => ['Chercheur', 'Scientifique', 'Data analyst', 'Biologiste'],
            'artistic' => ['Designer', 'Photographe', 'Musicien', 'Écrivain'],
            'social' => ['Enseignant', 'Médecin', 'Psychologue', 'Conseiller'],
            'enterprising' => ['Entrepreneur', 'Manager', 'Commercial', 'Avocat'],
            'conventional' => ['Comptable', 'Administratif', 'Secrétaire', 'Logisticien'],
        ];
        
        $careers = $careerMapping[$personalityType] ?? $careerMapping[$interestType] ?? ['Consultant', 'Analyste', 'Gestionnaire'];
        
        // Générer l'explication
        $explanation = "Basé sur votre profil de personnalité (" . ucfirst($personalityType) . 
                       ") et vos centres d'intérêt (" . ucfirst($interestType) . 
                       "), voici les carrières qui correspondent le mieux à votre profil.\n\n";
        $explanation .= "Votre moyenne générale est de " . $averageScore . "/20, ce qui montre " . 
                       ($averageScore >= 14 ? "d'excellentes capacités académiques." : 
                       ($averageScore >= 10 ? "de bonnes bases académiques à renforcer." : "des efforts à fournir sur le plan académique."));
        
        // Points forts/faibles basés sur les scores
        $strengths = [];
        $weaknesses = [];
        
        foreach ($scores['personality'] as $trait => $score) {
            if ($score >= 4) {
                $strengths[] = $this->getStrengthDescription($trait);
            } elseif ($score <= 2) {
                $weaknesses[] = $this->getWeaknessDescription($trait);
            }
        }
        
        return [
            'careers' => $careers,
            'explanation' => $explanation,
            'strengths' => $strengths,
            'weaknesses' => $weaknesses,
            'personality_type' => $personalityType,
            'interest_type' => $interestType,
        ];
    }
    
    private function getStrengthDescription($trait)
    {
        $descriptions = [
            'openness' => 'Créativité et ouverture d\'esprit',
            'conscientiousness' => 'Rigueur et organisation',
            'extraversion' => 'Aisance sociale et communication',
            'agreeableness' => 'Empathie et collaboration',
            'neuroticism' => 'Sensibilité artistique',
        ];
        return $descriptions[$trait] ?? ucfirst($trait);
    }
    
    private function getWeaknessDescription($trait)
    {
        $descriptions = [
            'openness' => 'Difficulté à sortir de sa zone de confort',
            'conscientiousness' => 'Tendance à la procrastination',
            'extraversion' => 'Timidité en groupe',
            'agreeableness' => 'Difficulté à dire non',
            'neuroticism' => 'Sensibilité au stress',
        ];
        return $descriptions[$trait] ?? ucfirst($trait);
    }
    
    /**
     * Page en attente de génération
     */
    public function pending($id)
    {
        $report = Report::where('user_id', Auth::id())->findOrFail($id);
        
        return view('student.report.pending', compact('report'));
    }
    
    /**
     * Vérifier le statut du rapport (AJAX)
     */
    public function checkStatus($id)
    {
        $report = Report::where('user_id', Auth::id())->findOrFail($id);
        
        return response()->json([
            'status' => $report->status,
            'redirect' => $report->status == 'completed' ? route('student.report.show', $id) : null,
        ]);
    }
    
    /**
     * Afficher le rapport
     */
    public function show($id)
    {
        $report = Report::where('user_id', Auth::id())
            ->where('status', 'completed')
            ->findOrFail($id);
        
        return view('student.report.show', compact('report'));
    }
    
    /**
     * Liste des rapports de l'utilisateur
     */
    public function history()
    {
        $reports = Report::where('user_id', Auth::id())
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('student.report.history', compact('reports'));
    }
}