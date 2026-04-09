<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SurveyQuestion;

class SurveyQuestionSeeder extends Seeder
{
    public function run(): void
    {
        // Questions Big Five (personnalité)
        $questions = [
            // Extraversion
            [
                'question' => 'I enjoy meeting new people and making friends.',
                'question_ar' => 'أستمتع بمقابلة أشخاص جدد وتكوين صداقات.',
                'question_fr' => "J'apprécie rencontrer de nouvelles personnes et me faire des amis.",
                'category' => 'personality',
                'subcategory' => 'extraversion',
                'weight' => 1,
                'order' => 1,
            ],
            [
                'question' => 'I prefer to work in a team rather than alone.',
                'question_ar' => 'أفضل العمل ضمن فريق بدلاً من العمل بمفردي.',
                'question_fr' => 'Je préfère travailler en équipe plutôt que seul.',
                'category' => 'personality',
                'subcategory' => 'extraversion',
                'weight' => 1,
                'order' => 2,
            ],
            // Conscientiousness
            [
                'question' => 'I am always prepared and organized.',
                'question_ar' => 'أنا دائم الاستعداد ومنظم.',
                'question_fr' => 'Je suis toujours préparé et organisé.',
                'category' => 'personality',
                'subcategory' => 'conscientiousness',
                'weight' => 1,
                'order' => 3,
            ],
            [
                'question' => 'I complete tasks thoroughly and on time.',
                'question_ar' => 'أكمل المهام بدقة وفي الوقت المحدد.',
                'question_fr' => 'Je termine les tâches minutieusement et à temps.',
                'category' => 'personality',
                'subcategory' => 'conscientiousness',
                'weight' => 1,
                'order' => 4,
            ],
            // Openness
            [
                'question' => 'I enjoy learning new things and trying new experiences.',
                'question_ar' => 'أستمتع بتعلم أشياء جديدة وتجربة تجارب جديدة.',
                'question_fr' => "J'aime apprendre de nouvelles choses et essayer de nouvelles expériences.",
                'category' => 'personality',
                'subcategory' => 'openness',
                'weight' => 1,
                'order' => 5,
            ],
            // RIASEC - Realistic
            [
                'question' => 'I enjoy working with tools and machines.',
                'question_ar' => 'أحب العمل بالأدوات والآلات.',
                'question_fr' => "J'aime travailler avec des outils et des machines.",
                'category' => 'interest',
                'subcategory' => 'realistic',
                'weight' => 1,
                'order' => 6,
            ],
            // RIASEC - Investigative
            [
                'question' => 'I enjoy solving complex problems and conducting research.',
                'question_ar' => 'أستمتع بحل المشكلات المعقدة وإجراء البحوث.',
                'question_fr' => "J'aime résoudre des problèmes complexes et faire des recherches.",
                'category' => 'interest',
                'subcategory' => 'investigative',
                'weight' => 1,
                'order' => 7,
            ],
            // RIASEC - Artistic
            [
                'question' => 'I am creative and like to express myself through art or writing.',
                'question_ar' => 'أنا مبدع وأحب التعبير عن نفسي من خلال الفن أو الكتابة.',
                'question_fr' => 'Je suis créatif et j\'aime m\'exprimer à travers l\'art ou l\'écriture.',
                'category' => 'interest',
                'subcategory' => 'artistic',
                'weight' => 1,
                'order' => 8,
            ],
            // RIASEC - Social
            [
                'question' => 'I enjoy helping and teaching others.',
                'question_ar' => 'أستمتع بمساعدة وتعليم الآخرين.',
                'question_fr' => "J'aime aider et enseigner aux autres.",
                'category' => 'interest',
                'subcategory' => 'social',
                'weight' => 1,
                'order' => 9,
            ],
            // RIASEC - Enterprising
            [
                'question' => 'I enjoy leading and persuading others.',
                'question_ar' => 'أستمتع بقيادة الآخرين وإقناعهم.',
                'question_fr' => "J'aime diriger et persuader les autres.",
                'category' => 'interest',
                'subcategory' => 'enterprising',
                'weight' => 1,
                'order' => 10,
            ],
            // RIASEC - Conventional
            [
                'question' => 'I enjoy organizing data and following procedures.',
                'question_ar' => 'أستمتع بتنظيم البيانات واتباع الإجراءات.',
                'question_fr' => "J'aime organiser les données et suivre des procédures.",
                'category' => 'interest',
                'subcategory' => 'conventional',
                'weight' => 1,
                'order' => 11,
            ],
        ];
        
        foreach ($questions as $q) {
            SurveyQuestion::create($q);
        }
        
        $this->command->info('✅ Questions du sondage créées avec succès !');
    }
}