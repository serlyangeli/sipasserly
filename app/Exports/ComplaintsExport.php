<?php

namespace App\Exports;

use App\Models\Complaint;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ComplaintsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $month;
    protected $category;

    public function __construct($month = null, $category = null)
    {
        $this->month = $month;
        $this->category = $category;
    }

    public function collection()
    {
        $query = Complaint::with(['user', 'category']);
        
        if ($this->month) {
            $query->whereMonth('created_at', date('m', strtotime($this->month)))
                  ->whereYear('created_at', date('Y', strtotime($this->month)));
        }
        
        if ($this->category) {
            $query->where('category_id', $this->category);
        }
        
        return $query->latest()->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Siswa',
            'Kategori',
            'Judul',
            'Lokasi',
            'Status',
            'Prioritas',
            'Tanggal Dibuat',
        ];
    }

    public function map($complaint): array
    {
        return [
            $complaint->id,
            $complaint->user->name,
            $complaint->category->name,
            $complaint->title,
            $complaint->location,
            $complaint->status,
            $complaint->priority,
            $complaint->created_at->format('d/m/Y H:i'),
        ];
    }
}