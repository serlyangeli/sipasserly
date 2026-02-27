@extends('layouts.app')

@section('title', 'Detail Pengaduan')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Detail Pengaduan</h1>
        <a href="{{ route('admin.complaints.index') }}" class="btn btn-secondary">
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
                            <h6>Dibuat Oleh</h6>
                            <p>{{ $complaint->user->name }} ({{ $complaint->user->class }})</p>
                        </div>
                        <div class="col-md-6">
                            <h6>Tanggal Pengaduan</h6>
                            <p>{{ $complaint->created_at->translatedFormat('l, d F Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Feedback Form -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Berikan Feedback</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.complaints.addFeedback', $complaint) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <textarea name="message" class="form-control" rows="3" 
                                      placeholder="Tulis feedback untuk siswa..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send me-1"></i>Kirim Feedback
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Feedback History -->
            @if($complaint->feedbacks->count() > 0)
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Riwayat Feedback</h5>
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
        
        <!-- Status Update & Info -->
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Update Status</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.complaints.updateStatus', $complaint) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label class="form-label">Status Saat Ini</label>
                            <div class="alert alert-{{ $complaint->status_color }}" role="alert">
                                <strong>{{ $complaint->status }}</strong>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="status" class="form-label">Ubah Status</label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="Diajukan" {{ $complaint->status == 'Diajukan' ? 'selected' : '' }}>Diajukan</option>
                                <option value="Diproses" {{ $complaint->status == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="Selesai" {{ $complaint->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="priority" class="form-label">Prioritas</label>
                            <select name="priority" id="priority" class="form-select" required>
                                <option value="Rendah" {{ $complaint->priority == 'Rendah' ? 'selected' : '' }}>Rendah</option>
                                <option value="Sedang" {{ $complaint->priority == 'Sedang' ? 'selected' : '' }}>Sedang</option>
                                <option value="Tinggi" {{ $complaint->priority == 'Tinggi' ? 'selected' : '' }}>Tinggi</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-check-circle me-1"></i>Update Status
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Complaint Statistics -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Statistik</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Dibuat
                            <span>{{ $complaint->created_at->diffForHumans() }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Terakhir Diupdate
                            <span>{{ $complaint->updated_at->diffForHumans() }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Jumlah Feedback
                            <span>{{ $complaint->feedbacks->count() }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}
.timeline-item {
    position: relative;
}
.timeline-marker {
    position: absolute;
    left: -30px;
    top: 5px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
}
.timeline-content {
    padding: 5px 0;
}
</style>
@endsection