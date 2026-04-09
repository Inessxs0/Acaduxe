<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\StudentProfile;
use App\Models\StudentGrade;
use App\Models\SurveyResponse;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Afficher la liste des utilisateurs
     */
    public function index(Request $request)
    {
        $query = User::query();
        
        // Filtre par rôle
        if ($request->filled('role')) {
            $query->role($request->role);
        }
        
        // Filtre par recherche (nom ou email)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        // Filtre par statut (email vérifié ou non)
        if ($request->filled('verified')) {
            if ($request->verified == 'verified') {
                $query->whereNotNull('email_verified_at');
            } elseif ($request->verified == 'unverified') {
                $query->whereNull('email_verified_at');
            }
        }
        
        $users = $query->latest()->paginate(20);
        
        // Statistiques pour le dashboard
        $stats = [
            'total' => User::count(),
            'students' => User::role('student')->count(),
            'admins' => User::role('admin')->count(),
            'verified' => User::whereNotNull('email_verified_at')->count(),
        ];
        
        return view('admin.users.index', compact('users', 'stats'));
    }
    
    /**
     * Afficher le détail d'un utilisateur
     */
    public function show($id)
    {
        $user = User::with('studentProfile')->findOrFail($id);
        
        // Récupérer les notes de l'étudiant
        $grades = StudentGrade::where('user_id', $user->id)
            ->with('subject')
            ->get();
        
        // Récupérer les réponses au questionnaire
        $surveyResponses = SurveyResponse::where('user_id', $user->id)
            ->with('question')
            ->get();
        
        // Récupérer les rapports
        $reports = Report::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Récupérer les informations académiques depuis la session (si disponibles)
        $academicInfo = [
            'grade_level' => null,
            'stream' => null,
            'subjects' => [],
        ];
        
        return view('admin.users.show', compact('user', 'grades', 'surveyResponses', 'reports', 'academicInfo'));
    }
    
    /**
     * Formulaire d'édition d'un utilisateur
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }
    
    /**
     * Mettre à jour un utilisateur
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:8|confirmed',
        ]);
        
        $user->name = $request->name;
        $user->email = $request->email;
        
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        
        $user->save();
        
        return redirect()->route('admin.users.show', $user->id)
            ->with('success', 'Utilisateur mis à jour avec succès.');
    }
    
    /**
     * Bannir un utilisateur
     */
    public function ban($id)
    {
        $user = User::findOrFail($id);
        
        // Tu peux ajouter un champ 'banned_at' dans la table users
        // Pour l'instant, on bloque simplement l'accès en supprimant le rôle
        if ($user->hasRole('student')) {
            $user->removeRole('student');
        }
        
        return redirect()->back()->with('success', 'Utilisateur banni avec succès.');
    }
    
    /**
     * Activer un utilisateur (réactiver le rôle student)
     */
    public function activate($id)
    {
        $user = User::findOrFail($id);
        
        if (!$user->hasRole('student')) {
            $user->assignRole('student');
        }
        
        return redirect()->back()->with('success', 'Utilisateur activé avec succès.');
    }
    
    /**
     * Supprimer un utilisateur
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Supprimer les données associées
        StudentProfile::where('user_id', $user->id)->delete();
        StudentGrade::where('user_id', $user->id)->delete();
        SurveyResponse::where('user_id', $user->id)->delete();
        Report::where('user_id', $user->id)->delete();
        
        $user->delete();
        
        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }
    
    /**
     * Exporter les utilisateurs en CSV
     */
    public function export(Request $request)
    {
        $query = User::query();
        
        if ($request->filled('role')) {
            $query->role($request->role);
        }
        
        $users = $query->get();
        
        $filename = 'utilisateurs_' . date('Y-m-d_H-i') . '.csv';
        $handle = fopen('php://temp', 'w+');
        
        // En-têtes CSV
        fputcsv($handle, ['ID', 'Nom', 'Email', 'Rôle', 'Inscrit le', 'Vérifié']);
        
        foreach ($users as $user) {
            fputcsv($handle, [
                $user->id,
                $user->name,
                $user->email,
                $user->roles->pluck('name')->implode(', '),
                $user->created_at->format('d/m/Y H:i'),
                $user->email_verified_at ? 'Oui' : 'Non',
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