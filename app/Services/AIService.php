<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIService
{
    protected $apiKey;
    protected $model;
    protected $apiUrl;

    public function __construct()
    {
        $this->apiKey = env('OPENAI_API_KEY');
        $this->model = env('OPENAI_MODEL', 'gpt-3.5-turbo');
        $this->apiUrl = 'https://api.openai.com/v1/chat/completions';
    }

    /**
     * Générer une explication personnalisée pour l'étudiant
     */
    public function generateExplanation($studentData, $recommendations, $scores)
    {
        if (empty($this->apiKey)) {
            Log::warning('OpenAI API key not configured');
            return $this->getFallbackExplanation($studentData, $recommendations);
        }

        try {
            $prompt = $this->buildPrompt($studentData, $recommendations, $scores);
            
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($this->apiUrl, [
                'model' => $this->model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Tu es un conseiller d\'orientation professionnel expérimenté, bienveillant et encourageant. Tu parles français. Tu aides les étudiants à comprendre leurs forces, leurs faiblesses et les métiers qui leur correspondent.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'temperature' => 0.7,
                'max_tokens' => 800,
            ]);

            if ($response->successful()) {
                return $response->json()['choices'][0]['message']['content'];
            } else {
                Log::error('OpenAI API error: ' . $response->body());
                return $this->getFallbackExplanation($studentData, $recommendations);
            }
        } catch (\Exception $e) {
            Log::error('OpenAI exception: ' . $e->getMessage());
            return $this->getFallbackExplanation($studentData, $recommendations);
        }
    }

    /**
     * Construire le prompt pour l'API
     */
    private function buildPrompt($studentData, $recommendations, $scores)
    {
        $name = $studentData['name'] ?? 'Cher étudiant';
        $gradeLevel = $studentData['grade_level'] ?? 'secondaire';
        $stream = $studentData['stream'] ?? '';
        $averageScore = $studentData['average_score'] ?? 0;
        
        // Extraire les forces et faiblesses
        $strengths = implode(', ', $recommendations['strengths'] ?? []);
        $weaknesses = implode(', ', $recommendations['weaknesses'] ?? []);
        
        // Extraire les métiers recommandés
        $careers = implode(', ', array_slice($recommendations['careers'] ?? [], 0, 5));
        
        // Extraire les parcours recommandés
        $paths = implode(', ', array_slice($recommendations['paths'] ?? [], 0, 3));
        
        return "Fais un bilan d'orientation personnalisé pour {$name} qui est en {$gradeLevel} (filière: {$stream}) avec une moyenne générale de {$averageScore}/20.

Points forts: {$strengths}
Points à améliorer: {$weaknesses}

Métiers recommandés: {$careers}
Parcours académiques recommandés: {$paths}

Rédige un message encourageant d'environ 300 mots qui:
1. Félicite l'étudiant pour son travail
2. Explique ses points forts
3. Donne des conseils concrets pour progresser
4. Présente les métiers qui pourraient lui correspondre
5. L'encourage à poursuivre ses efforts";
    }

    /**
     * Texte alternatif si l'API OpenAI n'est pas disponible
     */
    private function getFallbackExplanation($studentData, $recommendations)
    {
        $name = $studentData['name'] ?? 'Cher étudiant';
        $career = $recommendations['careers'][0] ?? 'dans le domaine qui te correspond';
        
        return "Bonjour {$name} !\n\n"
            . "Félicitations pour avoir complété ton bilan d'orientation ! "
            . "Ton profil montre de belles qualités qui pourraient t'orienter vers {$career}.\n\n"
            . "Continue à travailler tes points forts et à progresser dans les matières où tu as plus de difficultés. "
            . "N'hésite pas à explorer les métiers recommandés et à discuter avec des professionnels du secteur.\n\n"
            . "Nous te souhaitons beaucoup de succès dans ton parcours !";
    }
}