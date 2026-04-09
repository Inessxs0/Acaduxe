<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Stream;
use App\Models\Subject;
use Illuminate\Http\Request;

class AcademicController extends Controller
{
    // =============================================
    // GESTION DES NIVEAUX (GRADES)
    // =============================================
    
    public function gradesIndex(Request $request)
    {
        $grades = Grade::orderBy('order')->paginate(10);
        
        $stats = [
            'total' => Grade::count(),
            'active' => Grade::where('is_active', true)->count(),
        ];
        
        return view('admin.academic.grades.index', compact('grades', 'stats'));
    }
    
    public function gradesCreate()
    {
        return view('admin.academic.grades.create');
    }
    
    public function gradesStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'name_ar' => 'nullable|string|max:255',
            'name_fr' => 'nullable|string|max:255',
            'order' => 'required|integer',
            'is_active' => 'boolean',
        ]);
        
        Grade::create([
            'name' => $request->name,
            'name_ar' => $request->name_ar,
            'name_fr' => $request->name_fr,
            'order' => $request->order,
            'is_active' => $request->has('is_active'),
        ]);
        
        return redirect()->route('admin.academic.grades')
            ->with('success', 'Niveau scolaire ajouté avec succès.');
    }
    
    public function gradesEdit($id)
    {
        $grade = Grade::findOrFail($id);
        return view('admin.academic.grades.edit', compact('grade'));
    }
    
    public function gradesUpdate(Request $request, $id)
    {
        $grade = Grade::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'name_ar' => 'nullable|string|max:255',
            'name_fr' => 'nullable|string|max:255',
            'order' => 'required|integer',
            'is_active' => 'boolean',
        ]);
        
        $grade->update([
            'name' => $request->name,
            'name_ar' => $request->name_ar,
            'name_fr' => $request->name_fr,
            'order' => $request->order,
            'is_active' => $request->has('is_active'),
        ]);
        
        return redirect()->route('admin.academic.grades')
            ->with('success', 'Niveau scolaire mis à jour.');
    }
    
    public function gradesDestroy($id)
    {
        $grade = Grade::findOrFail($id);
        
        // Vérifier si des filières sont associées
        if ($grade->streams()->count() > 0) {
            return redirect()->back()->with('error', 'Impossible de supprimer : des filières sont associées à ce niveau.');
        }
        
        $grade->delete();
        return redirect()->back()->with('success', 'Niveau supprimé.');
    }
    
    public function gradesToggle($id)
    {
        $grade = Grade::findOrFail($id);
        $grade->is_active = !$grade->is_active;
        $grade->save();
        
        return redirect()->back()->with('success', 'Statut modifié.');
    }
    
    // =============================================
    // GESTION DES FILIÈRES (STREAMS)
    // =============================================
    
    public function streamsIndex(Request $request)
    {
        $query = Stream::with('grade');
        
        if ($request->filled('grade_id')) {
            $query->where('grade_id', $request->grade_id);
        }
        
        $streams = $query->orderBy('grade_id')->orderBy('name')->paginate(15);
        $grades = Grade::where('is_active', true)->orderBy('order')->get();
        
        $stats = [
            'total' => Stream::count(),
            'active' => Stream::where('is_active', true)->count(),
        ];
        
        return view('admin.academic.streams.index', compact('streams', 'grades', 'stats'));
    }
    
    public function streamsCreate()
    {
        $grades = Grade::where('is_active', true)->orderBy('order')->get();
        return view('admin.academic.streams.create', compact('grades'));
    }
    
    public function streamsStore(Request $request)
    {
        $request->validate([
            'grade_id' => 'required|exists:grades,id',
            'name' => 'required|string|max:255',
            'name_ar' => 'nullable|string|max:255',
            'name_fr' => 'nullable|string|max:255',
            'code' => 'required|string|unique:streams,code',
            'is_active' => 'boolean',
        ]);
        
        Stream::create([
            'grade_id' => $request->grade_id,
            'name' => $request->name,
            'name_ar' => $request->name_ar,
            'name_fr' => $request->name_fr,
            'code' => $request->code,
            'is_active' => $request->has('is_active'),
        ]);
        
        return redirect()->route('admin.academic.streams')
            ->with('success', 'Filière ajoutée avec succès.');
    }
    
    public function streamsEdit($id)
    {
        $stream = Stream::findOrFail($id);
        $grades = Grade::where('is_active', true)->orderBy('order')->get();
        return view('admin.academic.streams.edit', compact('stream', 'grades'));
    }
    
    public function streamsUpdate(Request $request, $id)
    {
        $stream = Stream::findOrFail($id);
        
        $request->validate([
            'grade_id' => 'required|exists:grades,id',
            'name' => 'required|string|max:255',
            'name_ar' => 'nullable|string|max:255',
            'name_fr' => 'nullable|string|max:255',
            'code' => 'required|string|unique:streams,code,' . $id,
            'is_active' => 'boolean',
        ]);
        
        $stream->update([
            'grade_id' => $request->grade_id,
            'name' => $request->name,
            'name_ar' => $request->name_ar,
            'name_fr' => $request->name_fr,
            'code' => $request->code,
            'is_active' => $request->has('is_active'),
        ]);
        
        return redirect()->route('admin.academic.streams')
            ->with('success', 'Filière mise à jour.');
    }
    
    public function streamsDestroy($id)
    {
        $stream = Stream::findOrFail($id);
        
        // Vérifier si des matières sont associées
        if ($stream->subjects()->count() > 0) {
            return redirect()->back()->with('error', 'Impossible de supprimer : des matières sont associées à cette filière.');
        }
        
        $stream->delete();
        return redirect()->back()->with('success', 'Filière supprimée.');
    }
    
    public function streamsToggle($id)
    {
        $stream = Stream::findOrFail($id);
        $stream->is_active = !$stream->is_active;
        $stream->save();
        
        return redirect()->back()->with('success', 'Statut modifié.');
    }
    
    // =============================================
    // GESTION DES MATIÈRES (SUBJECTS)
    // =============================================
    
    public function subjectsIndex(Request $request)
    {
        $query = Subject::query();
        
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active == 'active');
        }
        
        $subjects = $query->orderBy('name')->paginate(15);
        
        $stats = [
            'total' => Subject::count(),
            'active' => Subject::where('is_active', true)->count(),
        ];
        
        return view('admin.academic.subjects.index', compact('subjects', 'stats'));
    }
    
    public function subjectsCreate()
    {
        return view('admin.academic.subjects.create');
    }
    
    public function subjectsStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'name_ar' => 'nullable|string|max:255',
            'name_fr' => 'nullable|string|max:255',
            'code' => 'required|string|unique:subjects,code',
            'coefficient' => 'required|numeric|min:0.5|max:10',
            'is_active' => 'boolean',
        ]);
        
        Subject::create([
            'name' => $request->name,
            'name_ar' => $request->name_ar,
            'name_fr' => $request->name_fr,
            'code' => $request->code,
            'coefficient' => $request->coefficient,
            'is_active' => $request->has('is_active'),
        ]);
        
        return redirect()->route('admin.academic.subjects')
            ->with('success', 'Matière ajoutée avec succès.');
    }
    
    public function subjectsEdit($id)
    {
        $subject = Subject::findOrFail($id);
        return view('admin.academic.subjects.edit', compact('subject'));
    }
    
    public function subjectsUpdate(Request $request, $id)
    {
        $subject = Subject::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'name_ar' => 'nullable|string|max:255',
            'name_fr' => 'nullable|string|max:255',
            'code' => 'required|string|unique:subjects,code,' . $id,
            'coefficient' => 'required|numeric|min:0.5|max:10',
            'is_active' => 'boolean',
        ]);
        
        $subject->update([
            'name' => $request->name,
            'name_ar' => $request->name_ar,
            'name_fr' => $request->name_fr,
            'code' => $request->code,
            'coefficient' => $request->coefficient,
            'is_active' => $request->has('is_active'),
        ]);
        
        return redirect()->route('admin.academic.subjects')
            ->with('success', 'Matière mise à jour.');
    }
    
    public function subjectsDestroy($id)
    {
        $subject = Subject::findOrFail($id);
        
        // Vérifier si des filières sont associées
        if ($subject->streams()->count() > 0) {
            return redirect()->back()->with('error', 'Impossible de supprimer : des filières sont associées à cette matière.');
        }
        
        $subject->delete();
        return redirect()->back()->with('success', 'Matière supprimée.');
    }
    
    public function subjectsToggle($id)
    {
        $subject = Subject::findOrFail($id);
        $subject->is_active = !$subject->is_active;
        $subject->save();
        
        return redirect()->back()->with('success', 'Statut modifié.');
    }
    
    // =============================================
    // LIAISON FILIÈRES - MATIÈRES
    // =============================================
    
    public function streamSubjects($streamId)
    {
        $stream = Stream::with('subjects', 'grade')->findOrFail($streamId);
        $allSubjects = Subject::where('is_active', true)->orderBy('name')->get();
        $assignedSubjectIds = $stream->subjects->pluck('id')->toArray();
        
        return view('admin.academic.stream-subjects', compact('stream', 'allSubjects', 'assignedSubjectIds'));
    }
    
    public function assignSubjects(Request $request, $streamId)
    {
        $stream = Stream::findOrFail($streamId);
        $subjectIds = $request->input('subject_ids', []);
        
        $stream->subjects()->sync($subjectIds);
        
        return redirect()->route('admin.academic.streams')
            ->with('success', 'Matières assignées avec succès à la filière.');
    }
}