<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Pesanan - Admin DroneRent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <link href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-dark@4/dark.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body { 
            background: linear-gradient(rgba(0, 0, 0, 0.85), rgba(0, 0, 0, 0.9)), 
                        url('https://images.unsplash.com/photo-1473968512647-3e447244af8f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            font-family: 'Inter', sans-serif; 
            color: #e2e8f0;
            min-height: 100vh;
        }
        
        .sidebar { 
            width: 260px; 
            background: rgba(15, 23, 42, 0.95); 
            color: white; 
            position: fixed; 
            height: 100%; 
            overflow-y: auto;
            backdrop-filter: blur(10px);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar a { 
            color: rgba(255,255,255,0.7); 
            text-decoration: none; 
            padding: 12px 25px; 
            display: block; 
            transition: 0.3s;
            border-left: 3px solid transparent;
        }
        
        .sidebar a:hover { 
            color: white; 
            background: rgba(255,255,255,0.1); 
            border-left: 3px solid #2563eb;
        }
        
        .sidebar .active { 
            background: rgba(37, 99, 235, 0.2); 
            color: white; 
            font-weight: 600;
            border-left: 3px solid #2563eb;
        }
        
        .content { 
            flex-grow: 1; 
            padding: 30px; 
            margin-left: 260px; 
            width: calc(100% - 260px); 
        }
        
        .card { 
            border-radius: 15px; 
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
        }
        
        .table thead { 
            background: linear-gradient(90deg, rgba(15, 23, 42, 0.95) 0%, rgba(30, 41, 59, 0.95) 100%);
            color: white;
        }
        
        .table tbody tr { background: rgba(255, 255, 255, 0.9); }
        .table tbody td { color: #1e293b; vertical-align: middle; padding: 12px 8px; }
        
        .badge { padding: 6px 12px; border-radius: 50px; font-size: 0.7rem; font-weight: 600; }
        .bg-pending { background-color: #fef3c7 !important; color: #92400e !important; }
        .bg-confirmed { background-color: #dbeafe !important; color: #1e40af !important; }
        .bg-rented { background-color: #fef9c3 !important; color: #854d0e !important; }
        .bg-returned { background-color: #d1fae5 !important; color: #065f46 !important; }
        .bg-cancelled { background-color: #fee2e2 !important; color: #991b1b !important; }
        
        .btn-primary { background: linear-gradient(90deg, #2563eb 0%, #3b82f6 100%); border: none; border-radius: 50px; font-size: 0.8rem; padding: 6px 15px; }
        .btn-success { background: linear-gradient(90deg, #059669 0%, #10b981 100%); border: none; border-radius: 50px; font-size: 0.8rem; padding: 6px 15px; }
        
        .img-thumbnail-custom {
            width: 80px; height: 50px; object-fit: cover; border-radius: 8px; border: 2px solid #e2e8f0; cursor: pointer; transition: all 0.3s ease;
        }
        .img-thumbnail-custom:hover { transform: scale(1.1); border-color: #2563eb; }
        
        .modal-content { border-radius: 15px; background: rgba(255, 255, 255, 0.98); backdrop-filter: blur(20px); }
        .modal-header { background: linear-gradient(90deg, rgba(15, 23, 42, 0.95) 0%, rgba(30, 41, 59, 0.95) 100%); color: white; }
        
        .stats-box { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 15px; padding: 15px 25px; text-align: center; }
        
        .action-buttons { display: flex; flex-direction: column; gap: 8px; min-width: 140px; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="p-4 text-center">
        <h4 class="fw-bold text-primary"><i class="bi bi-airplane-fill"></i> DRONE RENT</h4>
        <small class="text-muted">Admin Panel</small>
    </div>
    <div class="py-3">
        <a href="{{ url('/admin') }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a href="{{ url('/admin/categories') }}"><i class="bi bi-tags me-2"></i> Manajemen Kategori</a>
        <a href="{{ url('/admin/drones') }}"><i class="bi bi-cpu me-2"></i> Manajemen Drone</a>
        <a href="{{ url('/admin/rentals') }}" class="active"><i class="bi bi-clipboard-check me-2"></i> Validasi Pesanan</a>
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
            <h3 class="fw-bold text-white">Validasi Pesanan & Pembayaran</h3>
            <p class="text-white-50">Kelola verifikasi identitas dan konfirmasi penyewaan.</p>
        </div>
        <div class="stats-box">
            <span class="d-block small text-white text-uppercase fw-bold">Total Transaksi</span>
            <span class="h4 fw-bold text-white mb-0">{{ $rentals->count() }}</span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4 py-3">Identitas & Penyewa</th>
                            <th>Drone</th>
                            <th>Durasi & Biaya</th>
                            <th>Foto Identitas</th>
                            <th>Bukti Bayar</th>
                            <th>Status</th>
                            <th class="pe-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rentals as $rent)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex flex-column">
                                    <span class="fw-bold text-dark">{{ $rent->identity_name }}</span>
                                    <small class="text-primary fw-semibold"><i class="bi bi-person-circle small"></i> {{ $rent->user->name }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="fw-bold d-block text-dark">{{ $rent->drone->name }}</span>
                                <span class="badge bg-light text-muted border">{{ $rent->drone->brand }}</span>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="text-muted small"><i class="bi bi-calendar-event me-1"></i> {{ date('d M Y', strtotime($rent->start_date)) }}</span>
                                    <span class="fw-bold text-primary">Rp {{ number_format($rent->total_price) }}</span>
                                </div>
                            </td>
                            <td>
                                @if($rent->identity_photo)
                                    <img src="{{ asset('storage/' . $rent->identity_photo) }}" class="img-thumbnail-custom" data-bs-toggle="modal" data-bs-target="#modalKTP{{ $rent->id }}">
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td>
                                @if($rent->payment_proof)
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalPayment{{ $rent->id }}"><i class="bi bi-receipt me-1"></i> Lihat</button>
                                @else
                                    <span class="badge bg-light text-muted border">Belum ada</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $statusClasses = ['pending'=>'bg-pending', 'confirmed'=>'bg-confirmed', 'rented'=>'bg-rented', 'returned'=>'bg-returned', 'cancelled'=>'bg-cancelled'];
                                    $statusTexts = ['pending'=>'PENDING', 'confirmed'=>'DIKONFIRMASI', 'rented'=>'DISEWA', 'returned'=>'DIKEMBALIKAN', 'cancelled'=>'DIBATALKAN'];
                                @endphp
                                <span class="badge {{ $statusClasses[$rent->status] ?? 'bg-secondary' }}">{{ $statusTexts[$rent->status] ?? strtoupper($rent->status) }}</span>
                            </td>
                            <td class="pe-4">
                                <div class="action-buttons">
                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $rent->id }}"><i class="bi bi-eye-fill me-1"></i> Detail</button>
                                    <form action="{{ url('/admin/rentals/' . $rent->id . '/status') }}" method="POST" class="d-flex swal-confirm-form">
                                        @csrf @method('PATCH')
                                        <select name="status" class="form-select form-select-sm me-1" style="font-size: 0.75rem;">
                                            <option value="pending" {{ $rent->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="confirmed" {{ $rent->status == 'confirmed' ? 'selected' : '' }}>Konfirmasi</option>
                                            <option value="rented" {{ $rent->status == 'rented' ? 'selected' : '' }}>Disewa</option>
                                            <option value="returned" {{ $rent->status == 'returned' ? 'selected' : '' }}>Kembali</option>
                                            <option value="cancelled" {{ $rent->status == 'cancelled' ? 'selected' : '' }}>Batal</option>
                                        </select>
                                        <button class="btn btn-sm btn-success" type="submit"><i class="bi bi-check-lg"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@foreach($rentals as $rent)
    <div class="modal fade" id="modalDetail{{ $rent->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content text-dark">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Detail Penyewaan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <h6 class="fw-bold text-primary">Informasi Penyewa</h6>
                            <p class="mb-1"><small class="text-muted">Nama Lengkap:</small><br><strong>{{ $rent->identity_name }}</strong></p>
                            <p class="mb-1"><small class="text-muted">WhatsApp:</small><br><strong>{{ $rent->whatsapp }}</strong></p>
                            <p class="mb-1"><small class="text-muted">Alamat:</small><br><strong>{{ $rent->address }}</strong></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6 class="fw-bold text-primary">Detail Sewa</h6>
                            <p class="mb-1"><small class="text-muted">Drone:</small><br><strong>{{ $rent->drone->name }} ({{ $rent->drone->brand }})</strong></p>
                            <p class="mb-1"><small class="text-muted">Durasi:</small><br><strong>{{ date('d M Y', strtotime($rent->start_date)) }} - {{ date('d M Y', strtotime($rent->end_date)) }}</strong></p>
                            <p class="mb-1"><small class="text-muted">Total Harga:</small><br><strong class="text-success">Rp {{ number_format($rent->total_price) }}</strong></p>
                        </div>
                    </div>
                    @if($rent->identity_photo)
                    <div class="mt-3 border-top pt-3">
                        <h6 class="fw-bold text-primary">Foto Identitas (KTP)</h6>
                        <img src="{{ asset('storage/' . $rent->identity_photo) }}" class="img-fluid rounded border shadow-sm" style="max-height: 250px; cursor: pointer;" onclick="window.open(this.src)">
                    </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $rent->whatsapp) }}" target="_blank" class="btn btn-success"><i class="bi bi-whatsapp me-1"></i> Chat WA</a>
                </div>
            </div>
        </div>
    </div>

    @if($rent->identity_photo)
    <div class="modal fade" id="modalKTP{{ $rent->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-dark">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Preview Identitas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="{{ asset('storage/' . $rent->identity_photo) }}" class="img-fluid rounded shadow" style="max-height: 450px;">
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($rent->payment_proof)
    <div class="modal fade" id="modalPayment{{ $rent->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-dark">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Bukti Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="{{ asset('storage/' . $rent->payment_proof) }}" class="img-fluid rounded shadow" style="max-height: 450px;">
                </div>
            </div>
        </div>
    </div>
    @endif
@endforeach

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const forms = document.querySelectorAll('.swal-confirm-form');
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const select = this.querySelector('select');
                const statusText = select.options[select.selectedIndex].text;
                const statusVal = select.value;

                let color = '#2563eb';
                if(statusVal === 'cancelled') color = '#dc3545';
                if(statusVal === 'returned') color = '#198754';

                Swal.fire({
                    title: 'Konfirmasi Update',
                    text: `Ubah status pesanan menjadi "${statusText}"?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: color,
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Update',
                    cancelButtonText: 'Batal',
                    background: '#1a1d21',
                    color: '#fff'
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
                });
            });
        });
    });
</script>
</body>
</html>