<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pengaduan SIPAS</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; color: #4361ee; }
        .header p { margin: 5px 0; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #4361ee; color: white; text-align: left; padding: 8px; }
        td { border: 1px solid #ddd; padding: 8px; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .summary { margin: 20px 0; padding: 15px; background-color: #f8f9fa; border-radius: 5px; }
        .footer { margin-top: 30px; text-align: center; color: #666; font-size: 10px; }
        .status-badge { padding: 3px 8px; border-radius: 3px; font-size: 10px; font-weight: bold; }
        .status-pending { background-color: #ffc107; color: #000; }
        .status-processing { background-color: #0dcaf0; color: #000; }
        .status-completed { background-color: #198754; color: #fff; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN PENGADUAN SARANA SEKOLAH</h2>
        <p>SIPAS - Sistem Informasi Pengaduan Sarana Sekolah</p>
        <p>Periode: {{ request('month') ? date('F Y', strtotime(request('month'))) : 'Semua Waktu' }}</p>
        <p>Tanggal Cetak: {{ date('d/m/Y H:i') }}</p>
    </div>

    <div class="summary">
        <h4>Ringkasan</h4>
        <p>Total Pengaduan: {{ $reports->count() }}</p>
        <p>Diajukan: {{ $reports->where('status', 'Diajukan')->count() }}</p>
        <p>Diproses: {{ $reports->where('status', 'Diproses')->count() }}</p>
        <p>Selesai: {{ $reports->where('status', 'Selesai')->count() }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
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
                    <span class="status-badge status-{{ strtolower($report->status) }}">
                        {{ $report->status }}
                    </span>
                </td>
                <td>{{ $report->priority }}</td>
                <td>{{ $report->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <hr>
        <p>Laporan ini dibuat otomatis oleh Sistem SIPAS</p>
        <p>&copy; {{ date('Y') }} SIPAS - SMK RPL</p>
    </div>
</body>
</html>