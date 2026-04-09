<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\StudentProfile;
use App\Models\StudentGrade;
use App\Models\SurveyResponse;
use App\Models\Report;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Récupérer le profil
        $profile = StudentProfile::where('user_id', $user->id)->first();
        
        // Récupérer les informations académiques depuis la session
        $gradeLevel = session('selected_grade_level');
        $stream = session('selected_stream');
        $subjects = session('subjects_grades', []);
        
        // ✅ CORRECTION : Vérifier si l'utilisateur a complété TOUTES les questions actives
        $totalQuestions = \App\Models\SurveyQuestion::where('is_active', true)->count();
        $userResponses = SurveyResponse::where('user_id', $user->id)->count();
        
        // Le survey est complété si l'utilisateur a répondu à toutes les questions
        $hasCompletedSurvey = ($totalQuestions > 0 && $userResponses >= $totalQuestions);
        
        // Récupérer le dernier rapport
        $latestReport = Report::where('user_id', $user->id)
            ->latest()
            ->first();
        
        // Statistiques
        $stats = [
            'has_profile' => !is_null($profile),
            'has_academic_info' => !is_null($gradeLevel) && !is_null($stream),
            'has_grades' => count($subjects) > 0,
            'has_survey' => $hasCompletedSurvey,
            'has_report' => !is_null($latestReport),
            'subjects_count' => count($subjects),
        ];
        
        // Calculer la moyenne générale (si des notes existent)
        $averageScore = 0;
        if (count($subjects) > 0) {
            $total = 0;
            foreach ($subjects as $subject) {
                $total += floatval($subject['score']);
            }
            $averageScore = round($total / count($subjects), 2);
        }
        
        return view('student.dashboard', compact(
            'user', 'profile', 'gradeLevel', 'stream', 
            'subjects', 'stats', 'averageScore', 'latestReport'
        ));
    }
}