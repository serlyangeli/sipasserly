<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Pengaduan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            body { font-size: 12px; }
            .no-print { display: none !important; }
            .page-break { page-break-before: always; }
        }
        .header { border-bottom: 3px solid #4361ee; margin-bottom: 20px; padding-bottom: 10px; }
        .logo { width: 80px; height: auto; }
        .table th { background-color: #4361ee !important; color: white !important; }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="no-print text-center mb-3">
            <button onclick="window.print()" class="btn btn-primary me-2">
                <i class="bi bi-printer"></i> Cetak
            </button>
            <button onclick="window.history.back()" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </button>
        </div>

        <div class="header text-center">
            <h2 class="text-primary">LAPORAN PENGADUAN SARANA SEKOLAH</h2>
            <h4>SIPAS - Sistem Informasi Pengaduan Sarana Sekolah</h4>
            <p class="mb-0">Periode: {{ request('month') ? date('F Y', strtotime(request('month'))) : 'Semua Waktu' }}</p>
            <p>Tanggal Cetak: {{ date('d/m/Y H:i') }}</p>
        </div>

        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center">
                        <h6>Total</h6>
                        <h3>{{ $reports->count() }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-dark">
                    <div class="card-body text-center">
                        <h6>Diajukan</h6>
                        <h3>{{ $reports->where('status', 'Diajukan')->count() }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body text-center">
                        <h6>Diproses</h6>
                        <h3>{{ $reports->where('status', 'Diproses')->count() }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body text-center">
                        <h6>Selesai</h6>
                        <h3>{{ $reports->where('status', 'Selesai')->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Siswa</th>
                        <th>Kategori</th>
                        <th>Judul</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Prioritas</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reports as $report)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $report->user->name }}</td>
                        <td>{{ $report->category->name }}</td>
                        <td>{{ $report->title }}</td>
                        <td>{{ $report->location }}</td>
                        <td>
                            <span class="badge bg-{{ $report->status_color }}">
                                {{ $report->status }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $report->priority_color }}">
                                {{ $report->priority }}
                            </span>
                        </td>
                        <td>{{ $report->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-5">
            <div class="row">
                <div class="col-md-8">
                    <div class="alert alert-info">
                        <h6>Keterangan:</h6>
                        <p class="mb-1"><span class="badge bg-warning">Diajukan</span> = Pengaduan baru diterima</p>
                        <p class="mb-1"><span class="badge bg-info">Diproses</span> = Sedang dalam penanganan</p>
                        <p class="mb-1"><span class="badge bg-success">Selesai</span> = Sudah selesai ditangani</p>
                    </div>
                </div>
                <div class="col-md-4 text-end">
                    <div class="mt-4">
                        <p>Mengetahui,</p>
                        <br><br><br>
                        <p><strong>Admin SIPAS</strong></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>