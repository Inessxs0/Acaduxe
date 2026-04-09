<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Report;
use App\Models\StudentProfile;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistiques pour l'admin
        $stats = [
            'total_users' => User::count(),
            'total_students' => User::role('student')->count(),
            'total_reports' => Report::count(),
            'completed_profiles' => StudentProfile::count(),
            'completed_reports' => Report::where('status', 'completed')->count(),
        ];
        
        // Derniers utilisateurs inscrits
        $recentUsers = User::latest()->take(5)->get();
        
        // Derniers rapports générés
        $recentReports = Report::with('user')->latest()->take(5)->get();
        
        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentReports'));
    }
}