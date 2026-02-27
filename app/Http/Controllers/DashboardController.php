<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function adminDashboard()
    {
        $totalComplaints = Complaint::count();
        $pendingComplaints = Complaint::where('status', 'Diajukan')->count();
        $processedComplaints = Complaint::where('status', 'Diproses')->count();
        $completedComplaints = Complaint::where('status', 'Selesai')->count();
        $totalStudents = User::where('role', 'siswa')->count();

        $recentComplaints = Complaint::with(['user', 'category'])
            ->latest()
            ->take(10)
            ->get();

        $statusData = [
            'Diajukan' => $pendingComplaints,
            'Diproses' => $processedComplaints,
            'Selesai' => $completedComplaints,
        ];

        return view('admin.dashboard', compact(
            'totalComplaints',
            'pendingComplaints',
            'processedComplaints',
            'completedComplaints',
            'totalStudents',
            'recentComplaints',
            'statusData'
        ));
    }

    public function siswaDashboard()
    {
        $user = auth()->user();
        
        $totalComplaints = $user->complaints()->count();
        $pendingComplaints = $user->complaints()->where('status', 'Diajukan')->count();
        $processedComplaints = $user->complaints()->where('status', 'Diproses')->count();
        $completedComplaints = $user->complaints()->where('status', 'Selesai')->count();

        $recentComplaints = $user->complaints()
            ->with('category')
            ->latest()
            ->take(5)
            ->get();

        return view('siswa.dashboard', compact(
            'totalComplaints',
            'pendingComplaints',
            'processedComplaints',
            'completedComplaints',
            'recentComplaints'
        ));
    }
}