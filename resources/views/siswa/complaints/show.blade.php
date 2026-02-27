@extends('layouts.app')

@section('title', 'Detail Pengaduan')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Detail Pengaduan</h1>
        <a href="{{ route('siswa.complaints.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <div class="row">
        <!-- Complaint Details -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Informasi Pengaduan</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6>Judul</h6>
                            <p class="mb-3">{{ $complaint->title }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6>Kategori</h6>
                            <p class="mb-3">{{ $complaint->category->name }}</p>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6>Lokasi</h6>
                            <p class="mb-3">{{ $complaint->location }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6>Prioritas</h6>
                            <span class="badge bg-{{ $complaint->priority_color }}">
                                {{ $complaint->priority }}
                            </span>
                        </div>
                    </div>
                    
                    <h6>Deskripsi</h6>
                    <div class="border rounded p-3 mb-4">
                        {{ $complaint->description }}
                    </div>
                    
                    @if($complaint->image)
                    <h6>Foto</h6>
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $complaint->image) }}" 
                             alt="Foto Pengaduan" 
                             class="img-fluid rounded" 
                             style="max-height: 300px;">
                    </div>
                    @endif
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Tanggal Pengaduan</h6>
                            <p>{{ $complaint->created_at->translatedFormat('l, d F Y H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6>Terakhir Diupdate</h6>
                            <p>{{ $complaint->updated_at->translatedFormat('l, d F Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Feedback from Admin -->
            @if($complaint->feedbacks->count() > 0)
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Feedback dari Admin</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @foreach($complaint->feedbacks as $feedback)
                        <div class="timeline-item mb-3">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <div class="d-flex justify-content-between">
                                    <h6 class="mb-1">{{ $feedback->admin->name }}</h6>
                                    <small class="text-muted">{{ $feedback->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="mb-0">{{ $feedback->message }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
        
        <!-- Status & Timeline -->
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Status Pengaduan</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="display-6 mb-2 text-{{ $complaint->status_color }}">
                            {{ $complaint->status }}
                        </div>
                        <p class="text-muted">Status saat ini</p>
                    </div>
                    
                    <!-- Timeline -->
                    <div class="timeline-vertical">
                        <div class="timeline-step {{ $complaint->status == 'Diajukan' || $complaint->status == 'Diproses' || $complaint->status == 'Selesai' ? 'active' : '' }}">
                            <div class="timeline-icon">
                                <i class="bi bi-send"></i>
                            </div>
                            <div class="timeline-content">
                                <h6>Diajukan</h6>
                                <p class="mb-0">Pengaduan telah diterima</p>
                                <small>{{ $complaint->created_at->format('d/m/Y H:i') }}</small>
                            </div>
                        </div>
                        
                        <div class="timeline-step {{ $complaint->status == 'Diproses' || $complaint->status == 'Selesai' ? 'active' : '' }}">
                            <div class="timeline-icon">
                                <i class="bi bi-gear"></i>
                            </div>
                            <div class="timeline-content">
                                <h6>Diproses</h6>
                                <p class="mb-0">Sedang dalam penanganan</p>
                                @if($complaint->status == 'Diproses' || $complaint->status == 'Selesai')
                                    <small>Diupdate: {{ $complaint->updated_at->format('d/m/Y H:i') }}</small>
                                @endif
                            </div>
                        </div>
                        
                        <div class="timeline-step {{ $complaint->status == 'Selesai' ? 'active' : '' }}">
                            <div class="timeline-icon">
                                <i class="bi bi-check-circle"></i>
                            </div>
                            <div class="timeline-content">
                                <h6>Selesai</h6>
                                <p class="mb-0">Pengaduan telah selesai</p>
                                @if($complaint->status == 'Selesai')
                                    <small>Selesai: {{ $complaint->updated_at->format('d/m/Y H:i') }}</small>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Complaint Info -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Informasi</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Nomor ID
                            <span class="badge bg-secondary">#{{ str_pad($complaint->id, 6, '0', STR_PAD_LEFT) }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Feedback
                            <span>{{ $complaint->feedbacks->count() }} pesan</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Durasi
                            <span>{{ $complaint->created_at->diffForHumans() }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline-vertical {
    position: relative;
    padding-left: 50px;
}
.timeline-step {
    position: relative;
    margin-bottom: 30px;
    min-height: 60px;
}
.timeline-step:last-child {
    margin-bottom: 0;
}
.timeline-step::before {
    content: '';
    position: absolute;
    left: -50px;
    top: 0;
    bottom: -30px;
    width: 2px;
    background-color: #dee2e6;
}
.timeline-step:last-child::before {
    bottom: 0;
}
.timeline-step.active::before {
    background-color: var(--primary-color);
}
.timeline-icon {
    position: absolute;
    left: -58px;
    top: 0;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #dee2e6;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
}
.timeline-step.active .timeline-icon {
    background-color: var(--primary-color);
    color: white;
}
.timeline-content {
    padding-top: 5px;
}
.timeline-content h6 {
    margin-bottom: 5px;
}
.timeline-content p {
    margin-bottom: 5px;
    color: #6c757d;
}
.timeline-content small {
    color: #adb5bd;
}

[data-bs-theme="dark"] .timeline-step::before {
    background-color: #495057;
}
[data-bs-theme="dark"] .timeline-icon {
    background-color: #495057;
    color: #adb5bd;
}
[data-bs-theme="dark"] .timeline-content p {
    color: #adb5bd;
}
</style>
@endsection