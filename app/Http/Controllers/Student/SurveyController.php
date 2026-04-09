<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SurveyQuestion;
use App\Models\SurveyResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SurveyController extends Controller
{
    /**
     * Démarrer le questionnaire
     */
    public function start()
    {
        // ✅ Vérifier si l'utilisateur a déjà complété le survey
        $totalQuestions = SurveyQuestion::where('is_active', true)->count();
        $existingResponses = SurveyResponse::where('user_id', Auth::id())->count();
        
        if ($existingResponses >= $totalQuestions) {
            return redirect()->route('student.dashboard')
                ->with('info', 'Vous avez déjà complété le questionnaire. Vous pouvez générer votre rapport depuis le tableau de bord.');
        }
        
        // Créer une nouvelle session de questionnaire
        $sessionId = Str::uuid()->toString();
        session(['survey_session_id' => $sessionId]);
        
        // Supprimer les anciennes réponses incomplètes de cette session (si existent)
        SurveyResponse::where('user_id', Auth::id())
            ->where('session_id', $sessionId)
            ->delete();
        
        return redirect()->route('student.survey.question', ['index' => 0]);
    }
    
    /**
     * Afficher une question
     */
    public function showQuestion($index)
    {
        // Récupérer toutes les questions actives
        $questions = SurveyQuestion::where('is_active', true)
            ->orderBy('order')
            ->get();
        
        // Vérifier si l'index est valide
        if ($index >= $questions->count()) {
            return redirect()->route('student.survey.complete');
        }
        
        $question = $questions[$index];
        $totalQuestions = $questions->count();
        $progress = round((($index + 1) / $totalQuestions) * 100);
        
        // Récupérer la réponse existante (si l'utilisateur a déjà répondu)
        $existingAnswer = SurveyResponse::where('user_id', Auth::id())
            ->where('session_id', session('survey_session_id'))
            ->where('question_id', $question->id)
            ->first();
        
        return view('student.survey.index', compact(
            'question', 'index', 'totalQuestions', 'progress', 'existingAnswer'
        ));
    }
    
    /**
     * Sauvegarder la réponse et passer à la question suivante
     */
    public function saveAnswer(Request $request, $index)
    {
        $request->validate([
            'answer' => 'required|integer|min:1|max:5',
        ]);
        
        // Récupérer la question
        $questions = SurveyQuestion::where('is_active', true)
            ->orderBy('order')
            ->get();
        
        if ($index >= $questions->count()) {
            return redirect()->route('student.survey.complete');
        }
        
        $question = $questions[$index];
        $sessionId = session('survey_session_id');
        
        // Sauvegarder ou mettre à jour la réponse
        SurveyResponse::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'question_id' => $question->id,
                'session_id' => $sessionId,
            ],
            [
                'answer_value' => $request->answer,
            ]
        );
        
        // Passer à la question suivante
        return redirect()->route('student.survey.question', ['index' => $index + 1]);
    }
    

    /**
     * Terminer le questionnaire et afficher les résultats
     */
    public function complete()
    {
        $sessionId = session('survey_session_id');
        
        // Récupérer toutes les réponses de cette session
        $responses = SurveyResponse::where('user_id', Auth::id())
            ->where('session_id', $sessionId)
            ->with('question')
            ->get();
        
        $totalQuestions = SurveyQuestion::where('is_active', true)->count();
        
        // Vérifier si toutes les questions ont été répondues
        if ($responses->count() < $totalQuestions) {
            return redirect()->route('student.survey.start')
                ->with('error', 'Veuillez répondre à toutes les questions.');
        }
        
        // Calculer les scores par catégorie (Big Five / RIASEC)
        $scores = $this->calculateScores($responses);
        
        // Sauvegarder les résultats en session
        session(['survey_scores' => $scores]);
        
        // ✅ NETTOYER la session du survey (optionnel mais recommandé)
        session()->forget('survey_session_id');
        
        // ✅ REDIRIGER VERS LE DASHBOARD avec message de succès
        return redirect()->route('student.dashboard')
            ->with('success', 'Félicitations ! Vous avez complété le questionnaire. Vous pouvez maintenant générer votre rapport personnalisé.');
    }
    
    /**
     * Calculer les scores par catégorie
     */
    private function calculateScores($responses)
    {
        $scores = [];
        
        foreach ($responses as $response) {
            $category = $response->question->category;
            $subcategory = $response->question->subcategory;
            
            if (!isset($scores[$category])) {
                $scores[$category] = [];
            }
            
            if (!isset($scores[$category][$subcategory])) {
                $scores[$category][$subcategory] = [
                    'total' => 0,
                    'count' => 0,
                    'score' => 0,
                ];
            }
            
            $scores[$category][$subcategory]['total'] += $response->answer_value;
            $scores[$category][$subcategory]['count']++;
        }
        
        // Calculer les moyennes
        foreach ($scores as $category => $subcategories) {
            foreach ($subcategories as $subcategory => $data) {
                $scores[$category][$subcategory]['score'] = round($data['total'] / $data['count'], 2);
            }
        }
        
        return $scores;
    }
}