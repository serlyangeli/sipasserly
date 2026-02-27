@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
<div class="container-fluid px-0 px-sm-3">
    <!-- Header dengan jam dan status -->
    <div class="bg-white p-3 shadow-sm mb-3">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <i class="bi bi-clock me-2"></i>
                <span class="fw-bold">8:26 AM</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted">Selesai</span>
                <span class="badge bg-danger rounded-pill">0</span>
            </div>
        </div>
    </div>

    <!-- Judul Pengaduan Terbaru -->
    <div class="px-3 px-sm-4 mb-3">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0">Pengaduan Terbaru</h5>
            <a href="{{ route('siswa.complaints.index') }}" class="text-primary text-decoration-none small">Lihat Semua</a>
        </div>
    </div>

    <!-- Empty State Pengaduan -->
    <div class="px-3 px-sm-4 mb-4">
        <div class="card border-0 bg-light">
            <div class="card-body text-center py-5">
                <i class="bi bi-inbox display-1 text-muted mb-3"></i>
                <p class="text-muted mb-0">Belum ada pengaduan</p>
            </div>
        </div>
    </div>

    <!-- Menu Cepat -->
    <div class="px-3 px-sm-4 mb-4">
        <h6 class="fw-bold mb-3">Menu Cepat</h6>
        <div class="row g-2">
            <div class="col-6 col-md-3">
                <a href="{{ route('siswa.complaints.create') }}" class="text-decoration-none">
                    <div class="card border-0 bg-light text-center p-3">
                        <i class="bi bi-plus-circle fs-4 text-primary mb-2"></i>
                        <span class="small">Buat Pengaduan</span>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('siswa.complaints.index') }}" class="text-decoration-none">
                    <div class="card border-0 bg-light text-center p-3">
                        <i class="bi bi-list-ul fs-4 text-primary mb-2"></i>
                        <span class="small">Pengaduan Saya</span>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('siswa.history.index') }}" class="text-decoration-none">
                    <div class="card border-0 bg-light text-center p-3">
                        <i class="bi bi-clock-history fs-4 text-primary mb-2"></i>
                        <span class="small">Riwayat</span>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('siswa.profile.index') }}" class="text-decoration-none">
                    <div class="card border-0 bg-light text-center p-3">
                        <i class="bi bi-person fs-4 text-primary mb-2"></i>
                        <span class="small">Profil Saya</span>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Status Pengaduan -->
    <div class="px-3 px-sm-4">
        <div class="card border-0 bg-light">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Status Pengaduan</h6>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small text-muted">Diajukan</span>
                    <span class="small fw-bold">{{ $pendingComplaints ?? 0 }}</span>
                </div>
                <div class="progress mb-2" style="height: 6px;">
                    <div class="progress-bar bg-warning" style="width: 0%"></div>
                </div>
                
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small text-muted">Diproses</span>
                    <span class="small fw-bold">{{ $processedComplaints ?? 0 }}</span>
                </div>
                <div class="progress mb-2" style="height: 6px;">
                    <div class="progress-bar bg-info" style="width: 0%"></div>
                </div>
                
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small text-muted">Selesai</span>
                    <span class="small fw-bold">{{ $completedComplaints ?? 0 }}</span>
                </div>
                <div class="progress mb-2" style="height: 6px;">
                    <div class="progress-bar bg-success" style="width: 0%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media (max-width: 576px) {
    .container-fluid {
        padding-left: 0 !important;
        padding-right: 0 !important;
    }
    
    .card.bg-light {
        border-radius: 0 !important;
    }
    
    .col-6 .card {
        min-height: 90px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
}
</style>
@endsection