<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Grade;
use App\Models\Stream;
use App\Models\Subject;
use App\Models\StudentProfile;
use App\Models\StudentGrade;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class WizardController extends Controller
{
    /**
     * Étape 1 : Informations personnelles
     */
    public function step1()
    {
        // Récupérer le profil existant s'il y en a un
        $profile = Auth::user()->studentProfile;
        return view('student.wizard.step1', compact('profile'));
    }

    /**
     * Sauvegarder les informations personnelles
     */
    public function postStep1(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'gender' => 'required|in:male,female',
            'school_type' => 'required|in:public,private',
            'phone' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'city' => 'nullable|string|max:100',
        ]);

        // Créer ou mettre à jour le profil
        StudentProfile::updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'full_name' => $request->full_name,
                'gender' => $request->gender,
                'school_type' => $request->school_type,
                'phone' => $request->phone,
                'birth_date' => $request->birth_date,
                'city' => $request->city,
            ]
        );

        return redirect()->route('student.wizard.step2');
    }

    /**
     * Étape 2 : Niveau et filière
     */
    public function step2()
    {
        return view('student.wizard.step2');
    }

    /**
     * Sauvegarder le niveau et la filière
     */
    public function postStep2(Request $request)
    {
        $request->validate([
            'grade_level' => 'required|string|max:255',
            'stream' => 'required|string|max:255',
        ]);

        $gradeInput = $request->grade_level;
        $streamInput = $request->stream;

        // Récupérer ou créer le grade
        $grade = Grade::where('name', $gradeInput)
            ->orWhere('name_fr', $gradeInput)
            ->orWhere('name_ar', $gradeInput)
            ->first();

        if (!$grade) {
            $grade = Grade::create([
                'name' => $gradeInput,
                'is_active' => true,
            ]);
        }

        // Récupérer ou créer la filière (stream) pour ce grade
        $stream = Stream::where('grade_id', $grade->id)
            ->where(function ($query) use ($streamInput) {
                $query->where('name', $streamInput)
                      ->orWhere('name_fr', $streamInput)
                      ->orWhere('name_ar', $streamInput);
            })->first();

        if (!$stream) {
            $stream = Stream::create([
                'grade_id' => $grade->id,
                'name' => $streamInput,
                'code' => Str::upper(Str::slug($streamInput, '')) ?: 'STREAM'.time(),
                'is_active' => true,
            ]);
        }

        // Sauvegarder en session pour l'étape 3
        session([
            'selected_grade_level' => $grade->id,
            'selected_stream' => $stream->id,
        ]);

        return redirect()->route('student.wizard.step3');
    }

    /**
     * Étape 3 : Saisie des notes
     */
    public function step3()
    {
        $streamId = session('selected_stream');
        
        if (!$streamId) {
            return redirect()->route('student.wizard.step2');
        }

        $stream = Stream::with('subjects')->find($streamId);

        if (!$stream) {
            return redirect()->route('student.wizard.step2')
                ->with('error', 'La filière sélectionnée est introuvable. Réessayez.');
        }

        $subjects = $stream->subjects()->where('is_active', true)->get();
        
        // Récupérer les notes existantes
        $existingGrades = StudentGrade::where('user_id', Auth::id())
            ->where('stream_id', $streamId)
            ->get()
            ->keyBy('subject_id');

        return view('student.wizard.step3', compact('stream', 'subjects', 'existingGrades'));
    }

    /**
     * Sauvegarder les notes
     */
    public function postStep3(Request $request)
    {
        $request->validate([
            'subjects' => 'required|array|min:1',
            'subjects.*.name' => 'required|string|max:255',
            'subjects.*.score' => 'required|numeric|min:0|max:20',
            'subjects.*.semester' => 'nullable|integer|min:1|max:2',
        ]);

        $streamId = session('selected_stream');
        if (!$streamId) {
            return redirect()->route('student.wizard.step2')
                ->with('error', 'Veuillez sélectionner une filière avant de saisir vos notes.');
        }

        $stream = Stream::findOrFail($streamId);
        $subjects = $request->input('subjects', []);

        foreach ($subjects as $subjectData) {
            $subjectName = trim($subjectData['name']);
            $score = $subjectData['score'];
            $semester = $subjectData['semester'] ?? 1;

            $subject = Subject::where('name', $subjectName)
                ->orWhere('name_fr', $subjectName)
                ->orWhere('name_ar', $subjectName)
                ->first();

            if (!$subject) {
                $subject = Subject::create([
                    'name' => $subjectName,
                    'code' => Str::upper(Str::slug($subjectName, '')) ?: 'SUBJ'.time(),
                    'is_active' => true,
                ]);
            }

            if (!$stream->subjects()->where('subject_id', $subject->id)->exists()) {
                $stream->subjects()->attach($subject->id);
            }

            StudentGrade::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'subject_id' => $subject->id,
                    'stream_id' => $streamId,
                ],
                [
                    'score' => $score,
                    'semester' => $semester,
                    'academic_year' => now()->year,
                ]
            );
        }

        // Conserver la saisie pour réutilisation éventuelle
        session(['subjects_grades' => $subjects]);

        return redirect()->route('student.wizard.step4');
    }
    /**
     * Étape 4 : Confirmation
     */
/**
 * Étape 4 : Confirmation
 */
public function step4()
{
    $profile = Auth::user()->studentProfile;
    $streamId = session('selected_stream');
    
    if (!$streamId) {
        return redirect()->route('student.wizard.step2')
            ->with('error', 'Veuillez sélectionner une filière.');
    }
    
    $stream = Stream::with('subjects', 'grade')->find($streamId);
    
    if (!$stream) {
        return redirect()->route('student.wizard.step2')
            ->with('error', 'Filière introuvable.');
    }
    
    $subjects = $stream->subjects;
    
    $grades = StudentGrade::where('user_id', Auth::id())
        ->where('stream_id', $streamId)
        ->get()
        ->keyBy('subject_id');
    
    // Construire un tableau avec les matières ET leurs notes
    $subjectsWithGrades = [];
    foreach ($subjects as $subject) {
        $subjectsWithGrades[] = [
            'name' => $subject->name,
            'score' => isset($grades[$subject->id]) ? $grades[$subject->id]->score : null,
        ];
    }
    
    $gradeLevel = $stream->grade->name ?? null;
    $streamName = $stream->name ?? null;

    return view('student.wizard.step4', compact('profile', 'stream', 'subjectsWithGrades', 'gradeLevel', 'streamName'));
}

    /**
     * Terminer le wizard et rediriger vers le questionnaire
     */
    public function complete()
    {
        // Vérifier que toutes les données sont présentes
        $profile = Auth::user()->studentProfile;
        $streamId = session('selected_stream');
        $grades = StudentGrade::where('user_id', Auth::id())
            ->where('stream_id', $streamId)
            ->count();

        if (!$profile || !$streamId || $grades == 0) {
            return redirect()->route('student.wizard.step1')
                ->with('error', 'Veuillez compléter toutes les étapes du wizard.');
        }

        // Rediriger vers le dashboard au lieu du survey
        return redirect()->route('student.dashboard')
            ->with('success', 'Vos informations ont été enregistrées avec succès ! Votre rapport a été généré.');
    }





    
}