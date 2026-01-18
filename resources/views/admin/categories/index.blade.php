<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-bootstrap-4/bootstrap-4.css" rel="stylesheet">
    <style>
        /* CSS UPDATE UNTUK MENYAMAKAN TEMA */
        body { display: flex; min-height: 100vh; background-color: #f1f5f9; font-family: 'Inter', sans-serif; }
        .sidebar { width: 260px; background: #0f172a; color: white; position: fixed; height: 100%; overflow-y: auto; }
        .sidebar a { color: rgba(255,255,255,0.7); text-decoration: none; padding: 12px 25px; display: block; transition: 0.3s; }
        .sidebar a:hover { color: white; background: rgba(255,255,255,0.1); }
        .sidebar .active { background: #2563eb; color: white; font-weight: 600; border-radius: 0 50px 50px 0; margin-right: 15px; }
        .content { flex-grow: 1; padding: 30px; margin-left: 260px; width: calc(100% - 260px); }
        .card { border-radius: 15px; border: none; overflow: hidden; }
        .table thead { background: #0f172a; color: white; }
        .btn-primary { background: #2563eb; border: none; border-radius: 50px; padding: 8px 20px; }
        .btn-danger { border-radius: 50px; }
        .modal-content { border-radius: 20px; border: none; }
        .modal-header { background: #0f172a; color: white; border-radius: 20px 20px 0 0; }
        .form-control { border-radius: 10px; padding: 10px 15px; }
        
        /* Custom SweetAlert Style */
        .swal2-popup { border-radius: 20px !important; font-family: 'Inter', sans-serif; }
        .swal2-styled.swal2-confirm { border-radius: 50px !important; background-color: #2563eb !important; padding: 10px 25px !important; }
        .swal2-styled.swal2-cancel { border-radius: 50px !important; padding: 10px 25px !important; }
    </style>
</head>
<body>

<div class="sidebar shadow">
    <div class="p-4 text-center">
        <h4 class="fw-bold text-primary"><i class="bi bi-airplane-fill"></i> DRONE RENT</h4>
    </div>
    <div class="py-3">
        <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a href="{{ route('categories.index') }}" class="active"><i class="bi bi-tags me-2"></i> Manajemen Kategori</a>
        <a href="{{ route('drones.index') }}"><i class="bi bi-cpu me-2"></i> Manajemen Drone</a>
        <a href="{{ route('admin.rentals.index') }}"><i class="bi bi-clipboard-check me-2"></i> Validasi Pesanan</a>
        <a href="{{ route('admin.rentals.report') }}"><i class="bi bi-graph-up-arrow me-2"></i> Laporan Keuangan</a>
    </div>
    <div class="mt-auto p-4">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-danger w-100 rounded-pill"><i class="bi bi-power me-2"></i> Logout</button>
        </form>
    </div>
</div>

<div class="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark">Daftar Kategori Drone</h3>
            <p class="text-muted mb-0">Kelola pengelompokan unit drone Anda.</p>
        </div>
        <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
        </button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4 py-3">#</th>
                        <th>Nama Kategori</th>
                        <th class="pe-4 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                    <tr>
                        <td class="ps-4">{{ $loop->iteration }}</td>
                        <td class="fw-bold text-dark">{{ $category->name }}</td>
                        <td class="pe-4 text-end">
                            <form id="delete-form-{{ $category->id }}" action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-outline-danger px-3" onclick="confirmDelete({{ $category->id }})">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Tambah Kategori Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">NAMA KATEGORI</label>
                        <input type="text" name="name" class="form-control shadow-sm" placeholder="Contoh: FPV atau Photography" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Fungsi Konfirmasi Hapus yang Bagus
    function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Kategori yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#2563eb',
            cancelButtonColor: '#dc3545',
            confirmButtonText: '<i class="bi bi-trash me-2"></i>Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }

    // Menampilkan alert sukses jika ada session
    @if(session('success'))
        Swal.fire({
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            icon: 'success',
            timer: 2000,
            showConfirmButton: false,
            timerProgressBar: true
        });
    @endif
</script>

</body>
</html>