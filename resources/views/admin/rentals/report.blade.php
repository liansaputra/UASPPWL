<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pendapatan - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        /* CSS UPDATE UNTUK MENYAMAKAN TEMA DASHBOARD */
        body { display: flex; min-height: 100vh; background-color: #f1f5f9; font-family: 'Inter', sans-serif; color: #1e293b; }
        
        /* Sidebar Styling */
        .sidebar { width: 260px; background: #0f172a; color: white; position: fixed; height: 100%; overflow-y: auto; z-index: 1000; border-right: 1px solid rgba(255,255,255,0.05); }
        .sidebar a { color: rgba(255,255,255,0.7); text-decoration: none; padding: 12px 25px; display: block; transition: all 0.3s; }
        .sidebar a:hover { color: white; background: rgba(255,255,255,0.1); }
        .sidebar .active { background: #2563eb; color: white; font-weight: 600; border-radius: 0 50px 50px 0; margin-right: 15px; }
        
        /* Content & Card Styling */
        .content { flex-grow: 1; padding: 35px; margin-left: 260px; width: calc(100% - 260px); }
        .card { border-radius: 20px; border: none; overflow: hidden; background: #ffffff; }
        
        /* Table Styling */
        .table { margin-bottom: 0; }
        .table thead th { background: #f8fafc; color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; font-weight: 700; padding: 15px; border-bottom: 2px solid #e2e8f0; }
        .table tbody td { padding: 15px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        .table-dark { background: #0f172a !important; border: none; }
        .table-dark td { padding: 20px !important; font-weight: 700; letter-spacing: 0.5px; }

        /* Print Optimization */
        @media print { 
            .btn, .sidebar, .filter-section, hr { display: none !important; } 
            .content { padding: 0; margin-left: 0; width: 100%; } 
            body { background: white; }
            .card { box-shadow: none; border: 1px solid #e2e8f0; }
            .table thead th { background: #eee !important; color: black !important; }
        }

        /* Elements */
        .btn-dark { background: #0f172a; border: none; border-radius: 50px; padding: 8px 20px; font-weight: 600; transition: all 0.3s; }
        .btn-dark:hover { background: #1e293b; transform: translateY(-1px); }
        .text-success { color: #10b981 !important; }
        .text-danger { color: #ef4444 !important; }
    </style>
</head>
<body>

<div class="sidebar shadow">
    <div class="p-4 text-center">
        <h4 class="fw-bold text-primary"><i class="bi bi-airplane-fill"></i> DRONE RENT</h4>
    </div>
    <hr class="mx-3 opacity-10">
    <div class="py-2">
        <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a href="{{ route('categories.index') }}"><i class="bi bi-tags me-2"></i> Manajemen Kategori</a>
        <a href="{{ route('drones.index') }}"><i class="bi bi-cpu me-2"></i> Manajemen Drone</a>
        <a href="{{ route('admin.rentals.index') }}"><i class="bi bi-clipboard-check me-2"></i> Validasi Pesanan</a>
        <a href="{{ route('admin.rentals.report') }}" class="active"><i class="bi bi-graph-up-arrow me-2"></i> Laporan Keuangan</a>
    </div>
    <hr class="mx-3 opacity-10">
    <div class="px-4 mt-2">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-danger w-100 rounded-pill"><i class="bi bi-power me-2"></i> Logout</button>
        </form>
    </div>
</div>

<div class="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Laporan Pendapatan Tahun {{ $year }}</h3>
            <p class="text-muted small mb-0">Rekapitulasi keuangan penyewaan drone secara bulanan.</p>
        </div>
        <button onclick="window.print()" class="btn btn-dark shadow-sm">
            <i class="bi bi-printer me-2"></i> Cetak Laporan (PDF)
        </button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Bulan</th>
                            <th>Jumlah Transaksi</th>
                            <th>Pendapatan Sewa</th>
                            <th>Pendapatan Denda</th>
                            <th class="pe-4">Total Omzet</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $grandTotal = 0; @endphp
                        @foreach($reportData as $data)
                        @php 
                            $subtotal = $data->total_sewa + $data->total_denda; 
                            $grandTotal += $subtotal;
                        @endphp
                        <tr>
                            <td class="ps-4 fw-semibold text-dark">{{ date("F", mktime(0, 0, 0, $data->month, 10)) }}</td>
                            <td><span class="badge bg-light text-primary border px-3 py-2 rounded-pill">{{ $data->total_transaksi }} Kali Sewa</span></td>
                            <td class="fw-medium text-dark">Rp {{ number_format($data->total_sewa, 0, ',', '.') }}</td>
                            <td class="text-danger">Rp {{ number_format($data->total_denda, 0, ',', '.') }}</td>
                            <td class="fw-bold text-success pe-4">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-dark">
                        <tr>
                            <td colspan="4" class="text-end py-3 ps-4">GRAND TOTAL PENDAPATAN</td>
                            <td class="pe-4 py-3">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>