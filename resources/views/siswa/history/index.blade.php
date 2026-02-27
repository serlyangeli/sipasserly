@extends('layouts.app')

@section('title', 'Riwayat Pengaduan')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Riwayat Pengaduan</h1>
        <a href="{{ route('siswa.dashboard') }}" class="btn btn-secondary">
            <i class="bi bi-house me-1"></i>Dashboard
        </a>
    </div>

    <!-- History Timeline -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Timeline Pengaduan</h5>
        </div>
        <div class="card-body">
            @forelse($complaints as $complaint)
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="text-center">
                                <div class="display-6 text-{{ $complaint->status_color }} mb-2">
                                    <i class="bi bi-{{ $complaint->status == 'Selesai' ? 'check-circle' : ($complaint->status == 'Diproses' ? 'gear' : 'clock') }}"></i>
                                </div>
                                <h6 class="mb-0">{{ $complaint->status }}</h6>
                                <small class="text-muted">{{ $complaint->created_at->format('d/m/Y') }}</small>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <h5 class="card-title">{{ $complaint->title }}</h5>
                            <p class="card-text mb-1">
                                <i class="bi bi-tag me-1"></i>{{ $complaint->category->name }}
                            </p>
                            <p class="card-text mb-1">
                                <i class="bi bi-geo-alt me-1"></i>{{ $complaint->location }}
                            </p>
                            <p class="card-text mb-3">
                                <i class="bi bi-flag me-1"></i>
                                <span class="badge bg-{{ $complaint->priority_color }}">
                                    {{ $complaint->priority }}
                                </span>
                            </p>
                            
                            @if($complaint->feedbacks->count() > 0)
                            <div class="alert alert-info mt-2">
                                <h6><i class="bi bi-chat-left-text me-1"></i>Feedback Terakhir:</h6>
                                <p class="mb-0">{{ $complaint->feedbacks->last()->message }}</p>
                                <small class="text-muted">
                                    - {{ $complaint->feedbacks->last()->admin->name }}, 
                                    {{ $complaint->feedbacks->last()->created_at->diffForHumans() }}
                                </small>
                            </div>
                            @endif
                        </div>
                        <div class="col-md-2 text-end">
                            <a href="{{ route('siswa.complaints.show', $complaint) }}" 
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye me-1"></i>Detail
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-md-6">
                            <small class="text-muted">
                                <i class="bi bi-calendar me-1"></i>
                                Dibuat: {{ $complaint->created_at->translatedFormat('l, d F Y H:i') }}
                            </small>
                        </div>
                        <div class="col-md-6 text-end">
                            <small class="text-muted">
                                <i class="bi bi-clock-history me-1"></i>
                                Terakhir diupdate: {{ $complaint->updated_at->diffForHumans() }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-5">
                <i class="bi bi-clock-history display-1 text-muted"></i>
                <h4 class="mt-3">Belum ada riwayat pengaduan</h4>
                <p class="text-muted">Anda belum membuat pengaduan apapun</p>
                <a href="{{ route('siswa.complaints.create') }}" class="btn btn-primary mt-2">
                    <i class="bi bi-plus-circle me-1"></i>Buat Pengaduan Pertama
                </a>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection