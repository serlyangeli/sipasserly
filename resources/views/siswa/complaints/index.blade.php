@extends('layouts.app')

@section('title', 'Pengaduan Saya')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Pengaduan Saya</h1>
        <a href="{{ route('siswa.complaints.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Buat Pengaduan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Complaints List -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Prioritas</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($complaints as $complaint)
                        <tr>
                            <td>{{ ($complaints->currentPage() - 1) * $complaints->perPage() + $loop->iteration }}</td>
                            <td>{{ Str::limit($complaint->title, 30) }}</td>
                            <td>{{ $complaint->category->name }}</td>
                            <td>{{ Str::limit($complaint->location, 20) }}</td>
                            <td>
                                <span class="badge bg-{{ $complaint->status_color }}">
                                    {{ $complaint->status }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $complaint->priority_color }}">
                                    {{ $complaint->priority }}
                                </span>
                            </td>
                            <td>{{ $complaint->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('siswa.complaints.show', $complaint) }}" 
                                       class="btn btn-info" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                <div class="py-5">
                                    <i class="bi bi-inbox display-1 text-muted"></i>
                                    <p class="mt-3">Belum ada pengaduan</p>
                                    <a href="{{ route('siswa.complaints.create') }}" class="btn btn-primary mt-2">
                                        Buat Pengaduan Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center">
                {{ $complaints->links() }}
            </div>
        </div>
    </div>
</div>
@endsection