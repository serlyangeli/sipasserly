<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Category;
use App\Models\User;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminComplaintController extends Controller
{
    public function index(Request $request)
    {
        $query = Complaint::with(['user', 'category']);
        
        // Filter
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }
        
        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        if ($request->has('student') && $request->student != '') {
            $query->where('user_id', $request->student);
        }
        
        $complaints = $query->latest()->paginate(10);
        $categories = Category::all();
        $students = User::where('role', 'siswa')->get();
        
        return view('admin.complaints.index', compact('complaints', 'categories', 'students'));
    }

    public function show(Complaint $complaint)
    {
        $complaint->load(['user', 'category', 'feedbacks.admin']);
        return view('admin.complaints.show', compact('complaint'));
    }

    public function updateStatus(Request $request, Complaint $complaint)
    {
        $request->validate([
            'status' => 'required|in:Diajukan,Diproses,Selesai',
            'priority' => 'required|in:Rendah,Sedang,Tinggi',
        ]);
        
        $complaint->update([
            'status' => $request->status,
            'priority' => $request->priority,
        ]);
        
        return redirect()->back()->with('success', 'Status pengaduan berhasil diperbarui.');
    }

    public function addFeedback(Request $request, Complaint $complaint)
    {
        $request->validate([
            'message' => 'required|string',
        ]);
        
        Feedback::create([
            'complaint_id' => $complaint->id,
            'admin_id' => auth()->id(),
            'message' => $request->message,
        ]);
        
        return redirect()->back()->with('success', 'Feedback berhasil ditambahkan.');
    }

    public function destroy(Complaint $complaint)
    {
        if ($complaint->image && Storage::exists($complaint->image)) {
            Storage::delete($complaint->image);
        }
        
        $complaint->delete();
        
        return redirect()->route('admin.complaints.index')->with('success', 'Pengaduan berhasil dihapus.');
    }
}