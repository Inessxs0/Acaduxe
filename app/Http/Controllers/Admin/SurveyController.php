<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SurveyQuestion;
use Illuminate\Http\Request;

class SurveyController extends Controller
{
    /**
     * Afficher la liste des questions
     */
    public function index(Request $request)
    {
        $query = SurveyQuestion::query();
        
        // Filtre par catégorie
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        
        // Filtre par statut (actif/inactif)
        if ($request->filled('status')) {
            $isActive = $request->status == 'active';
            $query->where('is_active', $isActive);
        }
        
        // Recherche par texte
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('question', 'like', "%{$search}%")
                  ->orWhere('question_ar', 'like', "%{$search}%")
                  ->orWhere('question_fr', 'like', "%{$search}%");
            });
        }
        
        $questions = $query->orderBy('order')->paginate(15);
        
        // Statistiques
        $stats = [
            'total' => SurveyQuestion::count(),
            'active' => SurveyQuestion::where('is_active', true)->count(),
            'inactive' => SurveyQuestion::where('is_active', false)->count(),
            'personality' => SurveyQuestion::where('category', 'personality')->count(),
            'interest' => SurveyQuestion::where('category', 'interest')->count(),
        ];
        
        return view('admin.survey.index', compact('questions', 'stats'));
    }
    
    /**
     * Formulaire d'ajout d'une question
     */
    public function create()
    {
        return view('admin.survey.create');
    }
    
    /**
     * Enregistrer une nouvelle question
     */
    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:500',
            'question_ar' => 'nullable|string|max:500',
            'question_fr' => 'nullable|string|max:500',
            'category' => 'required|in:personality,interest,cognitive',
            'subcategory' => 'nullable|string|max:100',
            'weight' => 'required|integer|min:1|max:10',
            'type' => 'required|in:likert_5,likert_7,multiple_choice,text',
            'options' => 'nullable|array',
            'is_active' => 'boolean',
        ]);
        
        $order = SurveyQuestion::max('order') + 1;
        
        SurveyQuestion::create([
            'question' => $request->question,
            'question_ar' => $request->question_ar,
            'question_fr' => $request->question_fr,
            'category' => $request->category,
            'subcategory' => $request->subcategory,
            'weight' => $request->weight,
            'type' => $request->type,
            'options' => $request->options,
            'order' => $order,
            'is_active' => $request->has('is_active'),
        ]);
        
        return redirect()->route('admin.survey.index')
            ->with('success', 'Question ajoutée avec succès.');
    }
    
    /**
     * Afficher le détail d'une question
     */
    public function show($id)
    {
        $question = SurveyQuestion::findOrFail($id);
        return view('admin.survey.show', compact('question'));
    }
    
    /**
     * Formulaire de modification
     */
    public function edit($id)
    {
        $question = SurveyQuestion::findOrFail($id);
        return view('admin.survey.edit', compact('question'));
    }
    
    /**
     * Mettre à jour une question
     */
    public function update(Request $request, $id)
    {
        $question = SurveyQuestion::findOrFail($id);
        
        $request->validate([
            'question' => 'required|string|max:500',
            'question_ar' => 'nullable|string|max:500',
            'question_fr' => 'nullable|string|max:500',
            'category' => 'required|in:personality,interest,cognitive',
            'subcategory' => 'nullable|string|max:100',
            'weight' => 'required|integer|min:1|max:10',
            'type' => 'required|in:likert_5,likert_7,multiple_choice,text',
            'options' => 'nullable|array',
            'is_active' => 'boolean',
        ]);
        
        $question->update([
            'question' => $request->question,
            'question_ar' => $request->question_ar,
            'question_fr' => $request->question_fr,
            'category' => $request->category,
            'subcategory' => $request->subcategory,
            'weight' => $request->weight,
            'type' => $request->type,
            'options' => $request->options,
            'is_active' => $request->has('is_active'),
        ]);
        
        return redirect()->route('admin.survey.index')
            ->with('success', 'Question mise à jour avec succès.');
    }
    
    /**
     * Supprimer une question
     */
    public function destroy($id)
    {
        $question = SurveyQuestion::findOrFail($id);
        $question->delete();
        
        return redirect()->route('admin.survey.index')
            ->with('success', 'Question supprimée avec succès.');
    }
    
    /**
     * Activer/Désactiver une question (toggle)
     */
    public function toggle($id)
    {
        $question = SurveyQuestion::findOrFail($id);
        $question->is_active = !$question->is_active;
        $question->save();
        
        $status = $question->is_active ? 'activée' : 'désactivée';
        return redirect()->back()->with('success', "Question {$status} avec succès.");
    }
    
    /**
     * Modifier le poids (importance) d'une question
     */
    public function updateWeight(Request $request, $id)
    {
        $request->validate([
            'weight' => 'required|integer|min:1|max:10',
        ]);
        
        $question = SurveyQuestion::findOrFail($id);
        $question->weight = $request->weight;
        $question->save();
        
        return redirect()->back()->with('success', 'Poids modifié avec succès.');
    }
    
    /**
     * Réorganiser l'ordre des questions
     */
    public function reorder(Request $request)
    {
        $orders = $request->input('order', []);
        
        foreach ($orders as $id => $order) {
            SurveyQuestion::where('id', $id)->update(['order' => $order]);
        }
        
        return response()->json(['success' => true]);
    }
    
    /**
     * Exporter les questions en CSV
     */
    public function export()
    {
        $questions = SurveyQuestion::orderBy('order')->get();
        
        $filename = 'questions_sondage_' . date('Y-m-d') . '.csv';
        $handle = fopen('php://temp', 'w+');
        
        fputcsv($handle, ['ID', 'Question (EN)', 'Question (AR)', 'Question (FR)', 'Catégorie', 'Sous-catégorie', 'Poids', 'Type', 'Actif', 'Ordre']);
        
        foreach ($questions as $q) {
            fputcsv($handle, [
                $q->id,
                $q->question,
                $q->question_ar,
                $q->question_fr,
                $q->category,
                $q->subcategory,
                $q->weight,
                $q->type,
                $q->is_active ? 'Oui' : 'Non',
                $q->order,
            ]);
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