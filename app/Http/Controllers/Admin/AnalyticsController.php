<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\StudentProfile;
use App\Models\StudentGrade;
use App\Models\SurveyResponse;
use App\Models\SurveyQuestion;
use App\Models\Report;
use App\Charts\MonthlyRegistrationsChart;
use App\Charts\MonthlyReportsChart;
use App\Charts\TopCareersChart;
use App\Charts\CommonWeaknessesChart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PDF;

class AnalyticsController extends Controller
{
    /**
     * Afficher le tableau de bord analytique
     */
    public function index(MonthlyRegistrationsChart $registrationsChart, MonthlyReportsChart $reportsChart, TopCareersChart $topCareersChart, CommonWeaknessesChart $weaknessesChart)
    {
        // =============================================
        // 1. STATISTIQUES GÉNÉRALES
        // =============================================
        
        $totalUsers = User::count();
        $totalStudents = User::role('student')->count();
        $totalAdmins = User::role('admin')->count();
        $totalReports = Report::where('status', 'completed')->count();
        $totalSurveys = SurveyResponse::distinct('user_id')->count('user_id');
        
        // Taux de complétion des rapports
        $completionRate = $totalStudents > 0 ? round(($totalReports / $totalStudents) * 100, 1) : 0;
        
        // Taux de complétion du questionnaire
        $studentsWithProfile = StudentProfile::count();
        $studentsWithSurvey = SurveyResponse::distinct('user_id')->count('user_id');
        $surveyCompletionRate = $studentsWithProfile > 0 ? round(($studentsWithSurvey / $studentsWithProfile) * 100, 1) : 0;
        
        // =============================================
        // 2. STATISTIQUES DES PROFILS
        // =============================================
        
        // Répartition par genre
        $genderStats = StudentProfile::select('gender', DB::raw('count(*) as total'))
            ->whereNotNull('gender')
            ->groupBy('gender')
            ->pluck('total', 'gender')
            ->toArray();
        $maleCount = $genderStats['male'] ?? 0;
        $femaleCount = $genderStats['female'] ?? 0;
        
        // Répartition par type d'école
        $schoolTypeStats = StudentProfile::select('school_type', DB::raw('count(*) as total'))
            ->whereNotNull('school_type')
            ->groupBy('school_type')
            ->pluck('total', 'school_type')
            ->toArray();
        $publicCount = $schoolTypeStats['public'] ?? 0;
        $privateCount = $schoolTypeStats['private'] ?? 0;
        
        // Top 10 des villes
        $topCities = StudentProfile::select('city', DB::raw('count(*) as total'))
            ->whereNotNull('city')
            ->where('city', '!=', '')
            ->groupBy('city')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();
        
        // =============================================
        // 3. STATISTIQUES ACADÉMIQUES
        // =============================================
        
        // Moyenne générale
        $averageGrades = StudentGrade::select(DB::raw('AVG(score) as average'))->first();
        $globalAverage = $averageGrades ? round($averageGrades->average, 2) : 0;
        
        // Meilleures matières
        $bestSubjects = StudentGrade::select('subject_id', DB::raw('AVG(score) as average'))
            ->with('subject')
            ->groupBy('subject_id')
            ->orderBy('average', 'desc')
            ->limit(5)
            ->get();
        
        // Pires matières
        $worstSubjects = StudentGrade::select('subject_id', DB::raw('AVG(score) as average'))
            ->with('subject')
            ->groupBy('subject_id')
            ->orderBy('average', 'asc')
            ->limit(5)
            ->get();
        
        // =============================================
        // 4. PARCOURS LES PLUS RECOMMANDÉS
        // =============================================
        
        $topPaths = [];
        $reports = Report::where('status', 'completed')
            ->whereNotNull('recommended_paths')
            ->get();
        
        $pathsCount = [];
        foreach ($reports as $report) {
            $paths = is_array($report->recommended_paths) ? $report->recommended_paths : json_decode($report->recommended_paths, true);
            if (is_array($paths)) {
                foreach ($paths as $path) {
                    $pathsCount[$path] = ($pathsCount[$path] ?? 0) + 1;
                }
            }
        }
        arsort($pathsCount);
        $topPaths = array_slice($pathsCount, 0, 10, true);
        
        // =============================================
        // 5. FAIBLESSES LES PLUS COMMUNES
        // =============================================
        
        $commonWeaknesses = [];
        $weaknessesCount = [];
        foreach ($reports as $report) {
            $weaknesses = is_array($report->weaknesses) ? $report->weaknesses : json_decode($report->weaknesses, true);
            if (is_array($weaknesses)) {
                foreach ($weaknesses as $weakness) {
                    $weaknessesCount[$weakness] = ($weaknessesCount[$weakness] ?? 0) + 1;
                }
            }
        }
        arsort($weaknessesCount);
        $commonWeaknesses = array_slice($weaknessesCount, 0, 10, true);
        
        // =============================================
        // 6. MÉTIERS LES PLUS RECOMMANDÉS
        // =============================================
        
        $topCareersList = [];
        $careersCount = [];
        foreach ($reports as $report) {
            $careers = is_array($report->recommended_careers) ? $report->recommended_careers : json_decode($report->recommended_careers, true);
            if (is_array($careers)) {
                foreach ($careers as $career) {
                    $careersCount[$career] = ($careersCount[$career] ?? 0) + 1;
                }
            }
        }
        arsort($careersCount);
        $topCareersList = array_slice($careersCount, 0, 10, true);
        
        // =============================================
        // 7. DONNÉES POUR LES GRAPHIQUES (mois par mois)
        // =============================================
        
        // Préparer les données pour les charts
        $months = [];
        $registrationsData = [];
        $reportsData = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthName = $date->format('M Y');
            $months[] = $monthName;
            
            // Inscriptions du mois
            $registrations = User::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            $registrationsData[] = $registrations;
            
            // Rapports du mois
            $reports = Report::where('status', 'completed')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            $reportsData[] = $reports;
        }
        
        // Configuration du chart des inscriptions
        $registrationsChart->labels($months);
        $registrationsChart->dataset('Inscriptions', 'line', $registrationsData)
            ->color('#3b82f6')
            ->backgroundColor('rgba(59, 130, 246, 0.1)');
        
        // Configuration du chart des rapports
        $reportsChart->labels($months);
        $reportsChart->dataset('Rapports générés', 'bar', $reportsData)
            ->color('#10b981')
            ->backgroundColor('rgba(16, 185, 129, 0.2)');
        
        // Configuration du chart des top métiers
        $topCareersChart->labels(array_keys($topCareersList));
        $topCareersChart->dataset('Recommandations', 'bar', array_values($topCareersList))
            ->color('#8b5cf6')
            ->backgroundColor('rgba(139, 92, 246, 0.2)');
        
        // Configuration du chart des faiblesses communes
        $weaknessesChart->labels(array_keys($commonWeaknesses));
        $weaknessesChart->dataset('Fréquence', 'horizontalBar', array_values($commonWeaknesses))
            ->color('#ef4444')
            ->backgroundColor('rgba(239, 68, 68, 0.2)');
        
        // =============================================
        // 8. PROFIL DE PERSONNALITÉ
        // =============================================
        
        $personalityScores = SurveyResponse::select('survey_questions.subcategory', DB::raw('AVG(survey_responses.answer_value) as average'))
            ->join('survey_questions', 'survey_responses.question_id', '=', 'survey_questions.id')
            ->where('survey_questions.category', 'personality')
            ->whereNotNull('survey_questions.subcategory')
            ->groupBy('survey_questions.subcategory')
            ->get();
        
        $riasecScores = SurveyResponse::select('survey_questions.subcategory', DB::raw('AVG(survey_responses.answer_value) as average'))
            ->join('survey_questions', 'survey_responses.question_id', '=', 'survey_questions.id')
            ->where('survey_questions.category', 'interest')
            ->whereNotNull('survey_questions.subcategory')
            ->groupBy('survey_questions.subcategory')
            ->get();
        
        // =============================================
        // 9. DERNIÈRES ACTIVITÉS
        // =============================================
        
        $recentUsers = User::latest()->limit(5)->get();
        $recentReports = Report::with('user')->where('status', 'completed')->latest()->limit(5)->get();
        
        return view('admin.analytics.index', compact(
            'totalUsers', 'totalStudents', 'totalAdmins', 'totalReports', 'totalSurveys',
            'completionRate', 'surveyCompletionRate', 'maleCount', 'femaleCount',
            'publicCount', 'privateCount', 'topCities', 'globalAverage',
            'bestSubjects', 'worstSubjects', 'topPaths', 'commonWeaknesses', 'topCareersList',
            'personalityScores', 'riasecScores', 'recentUsers', 'recentReports',
            'registrationsChart', 'reportsChart', 'topCareersChart', 'weaknessesChart'
        ));
    }
    
    /**
     * Exporter les analytics en PDF
     */
    public function exportPdf()
    {
        // Récupérer les mêmes données que pour l'affichage
        $totalUsers = User::count();
        $totalStudents = User::role('student')->count();
        $totalReports = Report::where('status', 'completed')->count();
        $completionRate = $totalStudents > 0 ? round(($totalReports / $totalStudents) * 100, 1) : 0;
        
        $topPaths = [];
        $reports = Report::where('status', 'completed')->whereNotNull('recommended_paths')->get();
        $pathsCount = [];
        foreach ($reports as $report) {
            $paths = is_array($report->recommended_paths) ? $report->recommended_paths : json_decode($report->recommended_paths, true);
            if (is_array($paths)) {
                foreach ($paths as $path) {
                    $pathsCount[$path] = ($pathsCount[$path] ?? 0) + 1;
                }
            }
        }
        arsort($pathsCount);
        $topPaths = array_slice($pathsCount, 0, 10, true);
        
        $commonWeaknesses = [];
        $weaknessesCount = [];
        foreach ($reports as $report) {
            $weaknesses = is_array($report->weaknesses) ? $report->weaknesses : json_decode($report->weaknesses, true);
            if (is_array($weaknesses)) {
                foreach ($weaknesses as $weakness) {
                    $weaknessesCount[$weakness] = ($weaknessesCount[$weakness] ?? 0) + 1;
                }
            }
        }
        arsort($weaknessesCount);
        $commonWeaknesses = array_slice($weaknessesCount, 0, 10, true);
        
        $topCareersList = [];
        $careersCount = [];
        foreach ($reports as $report) {
            $careers = is_array($report->recommended_careers) ? $report->recommended_careers : json_decode($report->recommended_careers, true);
            if (is_array($careers)) {
                foreach ($careers as $career) {
                    $careersCount[$career] = ($careersCount[$career] ?? 0) + 1;
                }
            }
        }
        arsort($careersCount);
        $topCareersList = array_slice($careersCount, 0, 10, true);
        
        $data = compact('totalUsers', 'totalStudents', 'totalReports', 'completionRate', 'topPaths', 'commonWeaknesses', 'topCareersList');
        
        $pdf = PDF::loadView('admin.analytics.pdf', $data);
        return $pdf->download('analytics_' . date('Y-m-d') . '.pdf');
    }
    
    /**
     * Exporter les analytics en Excel (CSV)
     */
    public function exportExcel()
    {
        $filename = 'analytics_' . date('Y-m-d') . '.csv';
        $handle = fopen('php://temp', 'w+');
        
        // En-têtes
        fputcsv($handle, ['Métrique', 'Valeur', 'Date']);
        
        // Données générales
        fputcsv($handle, ['Total Utilisateurs', User::count(), now()]);
        fputcsv($handle, ['Total Étudiants', User::role('student')->count(), now()]);
        fputcsv($handle, ['Total Rapports', Report::where('status', 'completed')->count(), now()]);
        fputcsv($handle, ['Taux de complétion', round((Report::where('status', 'completed')->count() / max(User::role('student')->count(), 1)) * 100, 1) . '%', now()]);
        
        // Parcours recommandés
        fputcsv($handle, [], []);
        fputcsv($handle, ['=== PARCOURS RECOMMANDÉS ===', '', '']);
        fputcsv($handle, ['Parcours', 'Nombre de recommandations', '']);
        
        $reports = Report::where('status', 'completed')->whereNotNull('recommended_paths')->get();
        $pathsCount = [];
        foreach ($reports as $report) {
            $paths = is_array($report->recommended_paths) ? $report->recommended_paths : json_decode($report->recommended_paths, true);
            if (is_array($paths)) {
                foreach ($paths as $path) {
                    $pathsCount[$path] = ($pathsCount[$path] ?? 0) + 1;
                }
            }
        }
        arsort($pathsCount);
        foreach ($pathsCount as $path => $count) {
            fputcsv($handle, [$path, $count, '']);
        }
        
        // Faiblesses communes
        fputcsv($handle, [], []);
        fputcsv($handle, ['=== FAIBLESSES COMMUNES ===', '', '']);
        fputcsv($handle, ['Faiblesse', 'Fréquence', '']);
        
        $weaknessesCount = [];
        foreach ($reports as $report) {
            $weaknesses = is_array($report->weaknesses) ? $report->weaknesses : json_decode($report->weaknesses, true);
            if (is_array($weaknesses)) {
                foreach ($weaknesses as $weakness) {
                    $weaknessesCount[$weakness] = ($weaknessesCount[$weakness] ?? 0) + 1;
                }
            }
        }
        arsort($weaknessesCount);
        foreach ($weaknessesCount as $weakness => $count) {
            fputcsv($handle, [$weakness, $count, '']);
        }
        
        // Métiers recommandés
        fputcsv($handle, [], []);
        fputcsv($handle, ['=== MÉTIERS RECOMMANDÉS ===', '', '']);
        fputcsv($handle, ['Métier', 'Nombre de recommandations', '']);
        
        $careersCount = [];
        foreach ($reports as $report) {
            $careers = is_array($report->recommended_careers) ? $report->recommended_careers : json_decode($report->recommended_careers, true);
            if (is_array($careers)) {
                foreach ($careers as $career) {
                    $careersCount[$career] = ($careersCount[$career] ?? 0) + 1;
                }
            }
        }
        arsort($careersCount);
        foreach ($careersCount as $career => $count) {
            fputcsv($handle, [$career, $count, '']);
        }
        
        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);
        
        return response($content, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);
    }
}