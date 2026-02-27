<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ComplaintController extends Controller
{
    public function index()
    {
        $complaints = auth()->user()->complaints()
            ->with('category')
            ->latest()
            ->paginate(10);
            
        return view('siswa.complaints.index', compact('complaints'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('siswa.complaints.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'priority' => 'required|in:Rendah,Sedang,Tinggi',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('complaints', 'public');
        }

        Complaint::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'image' => $imagePath,
            'priority' => $request->priority,
            'status' => 'Diajukan',
        ]);

        return redirect()->route('siswa.complaints.index')->with('success', 'Pengaduan berhasil dibuat.');
    }

    public function show(Complaint $complaint)
    {
        if ($complaint->user_id !== auth()->id()) {
            abort(403);
        }
        
        $complaint->load(['category', 'feedbacks.admin']);
        return view('siswa.complaints.show', compact('complaint'));
    }

    public function history()
    {
        $complaints = auth()->user()->complaints()
            ->with(['category', 'feedbacks'])
            ->latest()
            ->get();
            
        return view('siswa.history.index', compact('complaints'));
    }
}