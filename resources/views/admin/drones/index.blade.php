<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Drone - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    
    <style>
        /* CSS UPDATE: MODERNIZE THEME */
        body { display: flex; min-height: 100vh; background-color: #f1f5f9; font-family: 'Inter', sans-serif; color: #1e293b; }
        
        /* Sidebar Styling */
        .sidebar { width: 260px; background: #0f172a; color: white; position: fixed; height: 100%; overflow-y: auto; z-index: 1000; border-right: 1px solid rgba(255,255,255,0.05); }
        .sidebar a { color: rgba(255,255,255,0.7); text-decoration: none; padding: 12px 25px; display: block; transition: all 0.3s; }
        .sidebar a:hover { color: white; background: rgba(255,255,255,0.1); }
        .sidebar .active { background: #2563eb; color: white; font-weight: 600; border-radius: 0 50px 50px 0; margin-right: 15px; }
        
        /* Content Styling */
        .content { flex-grow: 1; padding: 35px; margin-left: 260px; width: calc(100% - 260px); }
        .card { border-radius: 20px; border: none; background: #ffffff; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        
        /* Premium Notification Alert */
        .custom-alert {
            background: #ffffff;
            border: none;
            border-left: 5px solid #10b981;
            border-radius: 12px;
            padding: 18px 25px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            animation: slideInRight 0.5s ease-out;
            margin-bottom: 25px;
        }

        @keyframes slideInRight {
            from { transform: translateX(30px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        /* Table Styling */
        .table thead th { background: #f8fafc; color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; font-weight: 700; padding: 15px; border-bottom: 2px solid #e2e8f0; }
        .table tbody td { padding: 15px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        
        /* Buttons & Badges */
        .btn-primary { background: #2563eb; border: none; border-radius: 50px; padding: 10px 24px; font-weight: 600; transition: 0.3s; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3); }
        .btn-warning { background: #fef3c7; color: #92400e; border: none; border-radius: 50px; font-weight: 600; }
        .btn-outline-danger { border-radius: 50px; border-width: 1.5px; font-weight: 600; }
        
        .badge { padding: 6px 14px; border-radius: 50px; font-weight: 700; font-size: 0.7rem; }
        .img-drone { object-fit: cover; border-radius: 12px; border: 1px solid #e2e8f0; transition: 0.3s; }
        .img-drone:hover { transform: scale(1.05); }

        /* SweetAlert Customization */
        .swal2-popup { border-radius: 20px !important; padding: 2rem !important; }
        .swal2-title { font-weight: 800 !important; color: #1e293b !important; }
        .swal2-confirm { border-radius: 50px !important; padding: 12px 35px !important; font-weight: 600 !important; }
        .swal2-cancel { border-radius: 50px !important; padding: 12px 35px !important; font-weight: 600 !important; }
    </style>
</head>
<body>

<div class="sidebar shadow">
    <div class="p-4 text-center">
        <h4 class="fw-bold text-primary"><i class="bi bi-airplane-fill"></i> DRONE RENT</h4>
    </div>
    <div class="py-2">
        <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a href="{{ route('categories.index') }}"><i class="bi bi-tags me-2"></i> Manajemen Kategori</a>
        <a href="{{ route('drones.index') }}" class="active"><i class="bi bi-cpu me-2"></i> Manajemen Drone</a>
        <a href="{{ route('admin.rentals.index') }}"><i class="bi bi-clipboard-check me-2"></i> Validasi Pesanan</a>
        <a href="{{ route('admin.rentals.report') }}"><i class="bi bi-graph-up-arrow me-2"></i> Laporan Keuangan</a>
    </div>
    <div class="px-4 mt-5">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-danger w-100 rounded-pill fw-bold"><i class="bi bi-power me-2"></i> Logout</button>
        </form>
    </div>
</div>

<div class="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Daftar Unit Drone</h3>
            <p class="text-muted small">Pantau dan kelola aset drone perusahaan Anda.</p>
        </div>
        <a href="{{ route('drones.create') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle-fill me-2"></i> Tambah Drone
        </a>
    </div>

    @if(session('success'))
        <div class="custom-alert alert alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill text-success fs-4 me-3"></i>
            <div class="alert-text">
                <span class="d-block fw-bold text-dark">Berhasil!</span>
                <span class="text-muted small">{{ session('success') }}</span>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Foto</th>
                            <th>Nama & Brand</th>
                            <th>Kategori</th>
                            <th>Harga / Hari</th>
                            <th>Status</th>
                            <th class="pe-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($drones as $drone)
                        <tr>
                            <td class="ps-4">
                                @if($drone->photo)
                                    <img src="{{ asset('storage/' . $drone->photo) }}" width="75" height="45" class="img-drone shadow-sm">
                                @else
                                    <div class="bg-light rounded text-center d-flex align-items-center justify-content-center shadow-sm" style="width: 75px; height: 45px;">
                                        <i class="bi bi-camera text-muted"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="fw-bold text-dark d-block">{{ $drone->name }}</span>
                                <small class="text-secondary">{{ $drone->brand }}</small>
                            </td>
                            <td><span class="badge bg-light text-primary border border-primary-subtle px-3">{{ $drone->category->name }}</span></td>
                            <td><span class="fw-bold text-dark">Rp {{ number_format($drone->price_per_day, 0, ',', '.') }}</span></td>
                            <td>
                                @if($drone->status == 'available')
                                    <span class="badge bg-success shadow-sm">Tersedia</span>
                                @elseif($drone->status == 'rented')
                                    <span class="badge bg-warning text-dark shadow-sm">Disewa</span>
                                @else
                                    <span class="badge bg-danger shadow-sm">Maintenance</span>
                                @endif
                            </td>
                            <td class="pe-4">
                                <div class="d-flex gap-2 justify-content-center">
                                    <a href="{{ route('drones.edit', $drone->id) }}" class="btn btn-sm btn-warning px-3 shadow-sm">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('drones.destroy', $drone->id) }}" method="POST" id="delete-form-{{ $drone->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-outline-danger px-3 shadow-sm" 
                                            onclick="confirmDelete('{{ $drone->id }}', '{{ $drone->name }}')">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 text-light"></i>
                                Belum ada data drone.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    /**
     * Fungsi konfirmasi hapus menggunakan SweetAlert2
     * Mengatasi masalah asinkron agar form dapat tersubmit dengan benar.
     */
    function confirmDelete(id, name) {
        Swal.fire({
            title: 'Hapus Unit Drone?',
            text: "Anda akan menghapus '" + name + "'. Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444', // Red 500
            cancelButtonColor: '#64748b', // Slate 500
            confirmButtonText: 'Ya, Hapus Sekarang',
            cancelButtonText: 'Batalkan',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Mencari form berdasarkan ID unik dan melakukan submit
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
</body>
</html>