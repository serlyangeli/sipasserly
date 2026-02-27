@extends('layouts.app')

@section('title', 'Profil Siswa')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Profil Saya</h1>
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        {{-- ================= PROFIL INFO ================= --}}
        <div class="col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-body">

                    {{-- AVATAR (CUMA INI YANG DI TENGAH) --}}
                    <div class="text-center mb-3">
                        <div class="mx-auto rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold"
                             style="width:100px;height:100px;font-size:36px;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    </div>

                    <h4 class="text-center mb-0">{{ auth()->user()->name }}</h4>
                    <p class="text-center text-muted mb-1">{{ auth()->user()->email }}</p>
                    <p class="text-center text-muted mb-3">{{ auth()->user()->class }}</p>

                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>NIS/NISN</span>
                            <strong>{{ auth()->user()->student_id }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>No. Telepon</span>
                            <strong>{{ auth()->user()->phone }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Total Pengaduan</span>
                            <strong>{{ auth()->user()->complaints->count() }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Member Sejak</span>
                            <strong>{{ auth()->user()->created_at->format('d/m/Y') }}</strong>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ================= EDIT PROFIL ================= --}}
        <div class="col-lg-8 mb-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Edit Profil</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('siswa.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control"
                                       value="{{ auth()->user()->name }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control"
                                       value="{{ auth()->user()->email }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">No. Telepon</label>
                                <input type="text" name="phone" class="form-control"
                                       value="{{ auth()->user()->phone }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kelas</label>
                                <input type="text" name="class" class="form-control"
                                       value="{{ auth()->user()->class }}" required>
                            </div>
                        </div>

                        <button class="btn btn-primary w-100">
                            Update Profil
                        </button>
                    </form>
                </div>
            </div>

            {{-- ================= GANTI PASSWORD ================= --}}
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Ganti Password</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('siswa.profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Password Saat Ini</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password Baru</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>

                        <button class="btn btn-warning w-100">
                            Ganti Password
                        </button>
                    </form>
                </div>
            </div>

            {{-- ================= TENTANG APLIKASI ================= --}}
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Tentang Aplikasi</h5>
                </div>
                <div class="card-body text-center">
                    <h4 class="fw-bold text-primary mb-2">SIPAS</h4>
                    <p class="text-muted mb-2">
                        Sistem Informasi Pengaduan Sarana Sekolah
                    </p>
                    <p class="mb-0">
                        Aplikasi ini digunakan oleh siswa untuk menyampaikan pengaduan terkait
                        sarana dan prasarana sekolah secara online agar dapat ditindaklanjuti
                        dengan cepat, transparan, dan terstruktur oleh pihak sekolah.
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
