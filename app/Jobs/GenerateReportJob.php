<?php

namespace App\Jobs;

use App\Models\Report;
use App\Models\StudentGrade;
use App\Models\User;
use App\Models\SurveyResponse;
use App\Services\AIService;
use App\Services\RecommendationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, SerializesModels;

    /**
     * The number of times the job may be attempted.
     */
    public $tries = 3;

    /**
     * The number of seconds to wait before retrying the job.
     */
    public $backoff = [60, 300, 900]; // 1 min, 5 min, 15 min

    protected $userId;
    protected $sessionId;
    protected $reportId;
    protected $gradeLevel;
    protected $streamId;

    public function __construct($userId, $sessionId, $reportId, $gradeLevel, $streamId)
    {
        $this->userId = $userId;
        $this->sessionId = $sessionId;
        $this->reportId = $reportId;
        $this->gradeLevel = $gradeLevel;
        $this->streamId = $streamId;
    }

    public function handle(RecommendationService $recommendationService, AIService $aiService)
    {
        try {
            $user = User::find($this->userId);
            if (!$user) {
                Log::error("User not found: {$this->userId}");
                $this->markReportFailed("Utilisateur non trouvé");
                return;
            }

            $report = Report::where('user_id', $this->userId)->find($this->reportId);
            if (!$report) {
                Log::error("Pending report not found: {$this->reportId}");
                return;
            }

            // Récupérer les données
            $profile = $user->studentProfile;
            $subjects = StudentGrade::where('user_id', $this->userId)
                ->where('stream_id', $this->streamId)
                ->with('subject')
                ->get()
                ->map(function ($grade) {
                    return [
                        'name' => $grade->subject->name ?? 'Unknown',
                        'score' => $grade->score,
                    ];
                })->toArray();

            $surveyResponses = SurveyResponse::where('user_id', $this->userId)
                ->where('session_id', $this->sessionId)
                ->with('question')
                ->get();

            // Analyser les données
            $gradesAnalysis = $recommendationService->analyzeGrades($subjects);
            $personalityScores = $recommendationService->analyzeSurvey($surveyResponses);
            $recommendations = $recommendationService->generateCareerRecommendations($gradesAnalysis, $personalityScores);
            $improvementRoadmap = $recommendationService->generateImprovementRoadmap(
                $gradesAnalysis['weaknesses'], 
                $gradesAnalysis['average_score']
            );

            // Préparer les données pour l'IA
            $studentData = [
                'name' => $profile->full_name ?? $user->name,
                'grade_level' => $this->gradeLevel,
                'stream' => $this->streamId,
                'average_score' => $gradesAnalysis['average_score'],
            ];

            // Générer l'explication par l'IA
            $aiExplanation = $aiService->generateExplanation($studentData, $recommendations, $personalityScores);

            // Mettre à jour le rapport existant
            $report->update([
                'strengths' => $gradesAnalysis['strengths'],
                'weaknesses' => $gradesAnalysis['weaknesses'],
                'personality_profile' => $personalityScores['personality'] ?? [],
                'interest_profile' => $personalityScores['interest'] ?? [],
                'recommended_paths' => $recommendations['paths'],
                'recommended_careers' => $recommendations['careers'],
                'ai_explanation' => $aiExplanation,
                'improvement_roadmap' => $improvementRoadmap,
                'status' => 'completed',
            ]);

            Log::info("Report generated for user {$this->userId}: Report ID {$report->id}");

        } catch (\Exception $e) {
            Log::error("Report generation failed for user {$this->userId} (Attempt {$this->attempts()}): " . $e->getMessage(), [
                'exception' => $e,
            ]);

            // Si c'est la dernière tentative, marquer comme échoué
            if ($this->attempts() >= $this->tries) {
                $this->markReportFailed($e->getMessage());
            } else {
                // Relancer le job avec backoff
                throw $e;
            }
        }
    }

    /**
     * Marquer le rapport comme échoué et notifier l'utilisateur
     */
    protected function markReportFailed(string $errorMessage)
    {
        $report = Report::where('user_id', $this->userId)->find($this->reportId);
        if ($report) {
            $report->update([
                'status' => 'failed',
                'error_message' => $errorMessage,
            ]);

            // TODO: Notifier l'utilisateur que la génération du rapport a échoué
            // Vous pouvez utiliser une notification ou un email
            Log::warning("Report {$this->reportId} marked as failed for user {$this->userId}");
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception)
    {
        Log::error("Report generation job permanently failed for user {$this->userId}", [
            'exception' => $exception,
        ]);

        $this->markReportFailed("Erreur système - Veuillez réessayer plus tard");
    }
}
