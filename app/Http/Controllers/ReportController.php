<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Category;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Complaint::with(['user', 'category']);
        
        if ($request->has('month') && $request->month != '') {
            $query->whereMonth('created_at', date('m', strtotime($request->month)))
                  ->whereYear('created_at', date('Y', strtotime($request->month)));
        }
        
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }
        
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        $reports = $query->latest()->get();
        $categories = Category::all();
        
        $summary = [
            'total' => $reports->count(),
            'diajukan' => $reports->where('status', 'Diajukan')->count(),
            'diproses' => $reports->where('status', 'Diproses')->count(),
            'selesai' => $reports->where('status', 'Selesai')->count(),
        ];
        
        return view('admin.reports.index', compact('reports', 'categories', 'summary'));
    }

    public function pdf(Request $request)
    {
        $query = Complaint::with(['user', 'category']);
        
        if ($request->has('month')) {
            $query->whereMonth('created_at', date('m', strtotime($request->month)))
                  ->whereYear('created_at', date('Y', strtotime($request->month)));
        }
        
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }
        
        $reports = $query->latest()->get();
        
        $pdf = Pdf::loadView('admin.reports.pdf', compact('reports'));
        return $pdf->download('laporan-pengaduan-' . date('Y-m-d') . '.pdf');
    }

    public function print(Request $request)
    {
        $query = Complaint::with(['user', 'category']);
        
        if ($request->has('month')) {
            $query->whereMonth('created_at', date('m', strtotime($request->month)))
                  ->whereYear('created_at', date('Y', strtotime($request->month)));
        }
        
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }
        
        $reports = $query->latest()->get();
        
        return view('admin.reports.print', compact('reports'));
    }
}