<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Sewa - DroneRent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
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
        
        .navbar { 
            background: rgba(15, 23, 42, 0.95) !important; 
            border-bottom: 3px solid #2563eb;
            backdrop-filter: blur(10px);
        }
        
        .card { 
            border-radius: 15px; 
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
        }
        
        .table thead { 
            background: linear-gradient(90deg, rgba(15, 23, 42, 0.95) 0%, rgba(30, 41, 59, 0.95) 100%);
        }
        
        .table tbody tr { 
            background: rgba(255, 255, 255, 0.95);
        }
        
        .table tbody td { 
            color: #1e293b;
        }
        
        .badge { 
            padding: 5px 12px; 
            border-radius: 50px; 
            font-size: 0.65rem; 
        }
        
        .bg-warning { background-color: rgba(254, 243, 199, 0.9) !important; color: #92400e !important; }
        .bg-primary { background-color: rgba(219, 234, 254, 0.9) !important; color: #1e40af !important; }
        .bg-success { background-color: rgba(209, 250, 229, 0.9) !important; color: #065f46 !important; }
        
        .btn-primary { 
            background: linear-gradient(90deg, #2563eb 0%, #3b82f6 100%); 
            border: none; 
            border-radius: 50px; 
            font-size: 0.8rem;
        }
        
        .btn-success { 
            background: linear-gradient(90deg, #059669 0%, #10b981 100%); 
            border: none; 
            border-radius: 50px; 
            font-size: 0.8rem;
        }
        
        .modal-content { 
            border-radius: 15px; 
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
        }
        
        .modal-header { 
            background: linear-gradient(90deg, rgba(15, 23, 42, 0.95) 0%, rgba(30, 41, 59, 0.95) 100%);
            color: white;
        }
        
        .payment-proof-img {
            max-width: 100%;
            max-height: 300px;
            border-radius: 8px;
            border: 2px solid #e2e8f0;
            cursor: pointer;
            object-fit: contain;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('user.dashboard') }}">
            <i class="bi bi-airplane-fill text-primary me-2"></i>DRONERENT
        </a>
        <div class="d-flex align-items-center">
            <a href="{{ route('user.dashboard') }}" class="btn btn-outline-light btn-sm rounded-pill px-3 me-2">
                <i class="bi bi-grid-fill me-1"></i> Katalog
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-danger btn-sm px-3">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="container">
    <div class="mb-4">
        <h3 class="fw-bold text-white">Riwayat Penyewaan Saya</h3>
        <p class="text-white-50">Pantau status transaksi dan unduh invoice penyewaan Anda.</p>
    </div>
    
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
            <i class="bi bi-exclamation-circle-fill me-2"></i> {{ session('error') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Drone</th>
                            <th>Durasi Sewa</th>
                            <th>Total Harga</th>
                            <th>Denda</th>
                            <th>Status</th>
                            <th class="pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rentals as $item)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $item->drone->name }}</div>
                                <small class="text-muted">{{ $item->drone->brand }}</small>
                            </td>
                            <td>
                                <div class="small">
                                    <i class="bi bi-calendar3 text-primary me-1"></i> 
                                    {{ date('d M Y', strtotime($item->start_date)) }}
                                    <span class="text-muted mx-1">s/d</span>
                                    <i class="bi bi-calendar3 text-primary me-1"></i>
                                    {{ date('d M Y', strtotime($item->end_date)) }}
                                </div>
                            </td>
                            <td>
                                <span class="fw-bold text-dark">Rp {{ number_format($item->total_price) }}</span>
                            </td>
                            <td>
                                <span class="fw-bold {{ $item->penalty > 0 ? 'text-danger' : 'text-muted' }}">
                                    {{ $item->penalty > 0 ? 'Rp ' . number_format($item->penalty) : '-' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $item->status == 'pending' ? 'warning' : ($item->status == 'rented' ? 'primary' : 'success') }}">
                                    {{ strtoupper($item->status) }}
                                </span>
                            </td>
                            <td class="pe-4">
                                <div class="d-flex gap-2">
                                    @if($item->status == 'pending' && !$item->payment_proof)
                                        <button type="button" 
                                                class="btn btn-success btn-sm"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#uploadModal{{ $item->id }}">
                                            <i class="bi bi-cloud-arrow-up me-1"></i> Upload Bukti
                                        </button>
                                    @endif

                                    @if($item->payment_proof)
                                        <button type="button" 
                                                class="btn btn-primary btn-sm"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#viewModal{{ $item->id }}">
                                            <i class="bi bi-eye me-1"></i> Lihat Bukti
                                        </button>
                                    @endif

                                    @if(in_array($item->status, ['confirmed', 'rented', 'returned']))
                                        <a href="{{ route('user.rentals.invoice', $item->id) }}" 
                                           class="btn btn-outline-dark btn-sm">
                                            <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i> Invoice
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="bi bi-clipboard-x text-muted mb-2 d-block" style="font-size: 2.5rem;"></i>
                                <h6 class="fw-bold text-dark mb-1">Belum ada transaksi penyewaan</h6>
                                <p class="text-muted mb-3">Mulai sewa drone pertama Anda dari katalog kami.</p>
                                <a href="{{ route('user.dashboard') }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-grid-fill me-1"></i> Lihat Katalog
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- MODALS -->
@foreach($rentals as $item)
    @if($item->status == 'pending' && !$item->payment_proof)
    <!-- Modal Upload Bukti Pembayaran -->
    <div class="modal fade" id="uploadModal{{ $item->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Upload Bukti Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('user.rentals.payment', $item->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="text-center mb-3">
                            <i class="bi bi-cloud-arrow-up text-primary" style="font-size: 2.5rem;"></i>
                            <p class="text-muted mt-2">Silakan upload bukti pembayaran untuk:</p>
                            <p class="fw-bold text-dark">{{ $item->drone->name }}</p>
                            <p class="text-primary fw-bold">Rp {{ number_format($item->total_price) }}</p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih File</label>
                            <input type="file" 
                                   name="payment_proof" 
                                   class="form-control" 
                                   accept="image/*,.pdf" 
                                   required>
                            <div class="form-text">Format: JPG, PNG, atau PDF (maks. 5MB)</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bi bi-cloud-arrow-up me-1"></i> Upload
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    @if($item->payment_proof)
    <!-- Modal Lihat Bukti Pembayaran -->
    <div class="modal fade" id="viewModal{{ $item->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Bukti Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center">
                        @if(pathinfo($item->payment_proof, PATHINFO_EXTENSION) == 'pdf')
                            <div class="mb-3">
                                <i class="bi bi-file-earmark-pdf-fill text-danger" style="font-size: 3rem;"></i>
                                <p class="small text-muted mt-2">File PDF Bukti Pembayaran</p>
                                <a href="{{ asset('storage/'.$item->payment_proof) }}" 
                                   target="_blank" 
                                   class="btn btn-primary btn-sm">
                                    <i class="bi bi-eye me-1"></i> Lihat PDF
                                </a>
                            </div>
                        @else
                            <img src="{{ asset('storage/'.$item->payment_proof) }}" 
                                 class="payment-proof-img mb-3" 
                                 alt="Bukti Pembayaran">
                            <p class="small text-muted">
                                <i class="bi bi-arrows-fullscreen me-1"></i> 
                                Klik gambar untuk memperbesar
                            </p>
                        @endif
                        
                        <div class="mt-3 text-start">
                            <div class="mb-2">
                                <span class="text-muted">Drone:</span>
                                <span class="fw-bold text-dark">{{ $item->drone->name }}</span>
                            </div>
                            <div class="mb-2">
                                <span class="text-muted">Total:</span>
                                <span class="fw-bold text-success">Rp {{ number_format($item->total_price) }}</span>
                            </div>
                            <div>
                                <span class="text-muted">Tanggal Upload:</span>
                                <span class="fw-bold text-dark">{{ $item->updated_at->format('d/m/Y H:i') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                    <a href="{{ asset('storage/'.$item->payment_proof) }}" 
                       download 
                       class="btn btn-primary btn-sm">
                        <i class="bi bi-download me-1"></i> Unduh
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif
@endforeach

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Validasi ukuran file
        const fileInputs = document.querySelectorAll('input[type="file"][name="payment_proof"]');
        fileInputs.forEach(input => {
            input.addEventListener('change', function() {
                const file = this.files[0];
                const maxSize = 5 * 1024 * 1024; // 5MB
                
                if (file && file.size > maxSize) {
                    alert('Ukuran file terlalu besar! Maksimal 5MB.');
                    this.value = '';
                }
            });
        });
        
        // Zoom gambar bukti pembayaran
        const proofImages = document.querySelectorAll('.payment-proof-img');
        proofImages.forEach(img => {
            img.addEventListener('click', function() {
                const src = this.src;
                const zoomModalHTML = `
                    <div class="modal fade" id="zoomImageModal" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content" style="background: transparent; border: none;">
                                <div class="modal-header border-0">
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-0 text-center">
                                    <img src="${src}" class="img-fluid rounded" style="max-height: 80vh;">
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                
                document.body.insertAdjacentHTML('beforeend', zoomModalHTML);
                const zoomModal = new bootstrap.Modal(document.getElementById('zoomImageModal'));
                zoomModal.show();
                
                document.getElementById('zoomImageModal').addEventListener('hidden.bs.modal', function() {
                    this.remove();
                });
            });
        });
    });
</script>
</body>
</html>