<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Rental Drone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --sidebar-bg: #0f172a;
            --sidebar-active: #1e293b;
            --primary-color: #3b82f6;
            --bg-body: #f8fafc;
        }

        body { 
            display: flex; 
            min-height: 100vh; 
            background-color: var(--bg-body); 
            font-family: 'Inter', sans-serif;
            margin: 0;
        }

        /* Sidebar Styling */
        .sidebar { 
            width: 280px; 
            background: var(--sidebar-bg); 
            color: #94a3b8; 
            transition: all 0.3s;
            position: sticky;
            top: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            color: white;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar a { 
            color: #94a3b8; 
            text-decoration: none; 
            padding: 12px 24px; 
            display: flex;
            align-items: center;
            gap: 12px;
            transition: 0.2s;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .sidebar a:hover { 
            color: white; 
            background: rgba(255,255,255,0.05);
        }

        .sidebar .active { 
            background: var(--sidebar-active); 
            color: white; 
            border-left: 4px solid var(--primary-color); 
        }

        .sidebar hr {
            border-color: rgba(255,255,255,0.1);
            margin: 1rem 0;
        }

        /* Content Styling */
        .content { 
            flex-grow: 1; 
            padding: 40px; 
            overflow-y: auto;
        }

        .welcome-text h3 {
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 5px;
        }

        /* Card Styling */
        .card-custom { 
            border: none; 
            border-radius: 16px; 
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.06);
            transition: transform 0.2s;
        }

        .card-custom:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 15px;
        }

        .bg-success-light { background: #dcfce7; color: #15803d; }
        .bg-warning-light { background: #fef9c3; color: #854d0e; }
        .bg-primary-light { background: #dbeafe; color: #1d4ed8; }

        .btn-logout {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: none;
            font-weight: 600;
            padding: 10px;
            border-radius: 10px;
            transition: 0.3s;
        }

        .btn-logout:hover {
            background: #ef4444;
            color: white;
        }

        .alert-custom {
            border-radius: 12px;
            background: #ffffff;
            border-left: 4px solid #0ea5e9;
        }

        /* Table Styling */
        .table thead th {
            background-color: #f8fafc;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.025em;
            font-weight: 600;
            color: #64748b;
            border-top: none;
        }
        
        .drone-img-preview {
            width: 50px;
            height: 40px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <i class="bi bi-airplane-engines-fill fs-3 text-primary"></i>
        <h4 class="mb-0 fw-bold">DRONE ADMIN</h4>
    </div>
    
    <hr class="mx-3">
    
    <a href="{{ route('admin.dashboard') }}" class="active">
        <i class="bi bi-grid-1x2-fill"></i> Dashboard
    </a>
    <a href="{{ route('categories.index') }}">
        <i class="bi bi-tags-fill"></i> Manajemen Kategori
    </a>
    <a href="{{ route('drones.index') }}">
        <i class="bi bi-cpu-fill"></i> Manajemen Drone
    </a>
    <a href="{{ route('admin.rentals.index') }}">
        <i class="bi bi-clipboard-check-fill"></i> Validasi Pesanan
    </a>
    
    <div class="mt-auto p-4">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn-logout w-100">
                <i class="bi bi-box-arrow-left me-2"></i> Logout
            </button>
        </form>
    </div>
</div>

<div class="content">
    <div class="welcome-text mb-4">
        <h3>Ringkasan Statistik</h3>
        <p class="text-muted">Selamat datang kembali, berikut adalah performa rental hari ini.</p>
    </div>

    @php
        $sewa = \App\Models\Rental::whereIn('status', ['confirmed', 'rented', 'returned'])->sum('total_price');
        $denda = \App\Models\Rental::sum('penalty');
        $total = $sewa + $denda;
        $pending = \App\Models\Rental::where('status', 'pending')->count();
        $dronesList = \App\Models\Drone::with('category')->latest()->take(5)->get();
    @endphp

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card card-custom h-100">
                <div class="card-body">
                    <div class="stat-icon bg-success-light">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <h6 class="text-muted small fw-bold text-uppercase">Total Pendapatan</h6>
                    <h3 class="text-dark fw-bold mb-1">Rp {{ number_format($total, 0, ',', '.') }}</h3>
                    <div class="mt-3 small">
                        <span class="text-muted">Sewa: <b class="text-dark">Rp{{ number_format($sewa, 0, ',', '.') }}</b></span><br>
                        <span class="text-muted">Denda: <b class="text-dark">Rp{{ number_format($denda, 0, ',', '.') }}</b></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-custom h-100">
                <div class="card-body">
                    <div class="stat-icon bg-warning-light">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <h6 class="text-muted small fw-bold text-uppercase">Pesanan Pending</h6>
                    <h3 class="text-dark fw-bold mb-1">{{ $pending }} Pesanan</h3>
                    <div class="mt-3">
                        <a href="{{ route('admin.rentals.index') }}" class="btn btn-sm btn-outline-warning rounded-pill px-3 fw-bold">
                            Validasi Sekarang <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-custom h-100">
                <div class="card-body">
                    <div class="stat-icon bg-primary-light">
                        <i class="bi bi-airplane"></i>
                    </div>
                    <h6 class="text-muted small fw-bold text-uppercase">Unit Drone</h6>
                    <h3 class="text-dark fw-bold mb-1">{{ \App\Models\Drone::count() }} Unit</h3>
                    <div class="mt-3 d-flex align-items-center gap-2">
                        <span class="badge bg-primary rounded-pill px-3">
                            {{ \App\Models\Drone::where('status', 'available')->count() }} Tersedia
                        </span>
                        <span class="text-muted small">Dalam inventaris</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom border-0 mt-5">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-0">
            <h5 class="fw-bold text-dark mb-0"><i class="bi bi-cpu me-2 text-primary"></i>Daftar Unit Drone Terbaru</h5>
            <a href="{{ route('drones.index') }}" class="btn btn-sm btn-link text-decoration-none fw-bold">Lihat Semua <i class="bi bi-chevron-right"></i></a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4 py-3">Drone</th>
                            <th>Kategori</th>
                            <th>Harga / Hari</th>
                            <th>Status</th>
                            <th class="pe-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dronesList as $drone)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center py-1">
                                    <img src="{{ asset('storage/' . $drone->photo) }}" class="drone-img-preview me-3 shadow-sm border">
                                    <div>
                                        <div class="fw-bold text-dark small">{{ $drone->name }}</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">{{ $drone->brand }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-light text-dark border fw-medium">{{ $drone->category->name }}</span></td>
                            <td class="fw-bold text-dark small">Rp {{ number_format($drone->price_per_day, 0, ',', '.') }}</td>
                            <td>
                                @if($drone->status == 'available')
                                    <span class="badge bg-success-subtle text-success border border-success px-3 rounded-pill" style="font-size: 0.7rem;">Tersedia</span>
                                @elseif($drone->status == 'rented')
                                    <span class="badge bg-warning-subtle text-warning border border-warning px-3 rounded-pill" style="font-size: 0.7rem;">Disewa</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger px-3 rounded-pill" style="font-size: 0.7rem;">Maintenance</span>
                                @endif
                            </td>
                            <td class="pe-4 text-end">
                                <a href="{{ route('drones.edit', $drone->id) }}" class="btn btn-sm btn-light rounded-pill px-3 shadow-sm">
                                    <i class="bi bi-pencil-square text-primary"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-info-circle d-block fs-2 mb-2"></i>
                                Belum ada unit drone yang ditambahkan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-5">
        <div class="alert alert-custom shadow-sm d-flex align-items-center p-4">
            <i class="bi bi-info-circle-fill text-info fs-4 me-3"></i>
            <div>
                <h6 class="mb-1 fw-bold text-dark">Sistem Perhitungan Denda Otomatis</h6>
                <p class="mb-0 text-muted small">Denda akan dihitung secara otomatis oleh sistem ketika status pesanan diubah menjadi <strong>'Returned'</strong> (Selesai), berdasarkan selisih tanggal kembali yang seharusnya.</p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>