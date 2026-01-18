<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Drone - {{ $drone->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-bootstrap-4/bootstrap-4.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #2563eb;
            --dark-color: #0f172a;
        }

        body { 
            font-family: 'Inter', sans-serif; 
            color: #1e293b; 
            background-image: url('https://images.unsplash.com/photo-1508614589041-895b88991e3e?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(15, 23, 42, 0.4); 
            z-index: -1;
        }
        
        .navbar { 
            background: rgba(15, 23, 42, 0.9) !important; 
            backdrop-filter: blur(10px);
            padding: 15px 0; 
            border-bottom: 2px solid var(--primary-color); 
        }
        
        .img-detail { 
            width: 100%; 
            height: 450px; 
            object-fit: cover; 
            border-radius: 24px; 
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2); 
        }

        .badge-category { 
            background-color: var(--primary-color); 
            color: white; 
            font-weight: 700; 
            padding: 8px 16px; 
            border-radius: 12px; 
        }
        
        .glass-card { 
            border: none; 
            border-radius: 24px; 
            background: rgba(255, 255, 255, 0.92); 
            backdrop-filter: blur(10px);
        }

        .sticky-card { position: sticky; top: 100px; }
        
        .form-control { 
            border-radius: 12px; 
            border: 1.5px solid #e2e8f0; 
            padding: 12px 15px; 
        }

        .btn-primary { 
            background: var(--primary-color); 
            border: none; 
            border-radius: 14px; 
            padding: 16px; 
            font-weight: 700;
        }

        .btn-back {
            background: rgba(0, 0, 0, 0.05);
            color: #64748b;
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            padding: 12px;
            font-weight: 600;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .barcode-section {
            background: #f8fafc;
            border: 2px dashed #cbd5e1;
            border-radius: 16px;
            padding: 15px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark mb-5 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('user.dashboard') }}">
            <i class="bi bi-airplane-fill me-2 text-primary"></i>DRONERENT
        </a>
        <div class="ms-auto">
            <a href="{{ route('user.rentals.index') }}" class="btn btn-outline-light btn-sm px-4 rounded-pill">
                <i class="bi bi-clock-history me-1"></i> Riwayat Sewa
            </a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <div class="row">
        <div class="col-md-7 mb-4">
            <img src="{{ asset('storage/'.$drone->photo) }}" class="img-detail mb-4" alt="{{ $drone->name }}">
            
            <div class="d-flex align-items-center mb-3">
                <span class="badge-category me-3">{{ $drone->category->name }}</span>
                <span class="text-white fw-medium"><i class="bi bi-tag-fill me-1 text-primary"></i> {{ $drone->brand }}</span>
            </div>
            
            <h1 class="text-white fw-bold mb-4" style="font-size: 3rem; text-shadow: 0 2px 4px rgba(0,0,0,0.5);">{{ $drone->name }}</h1>
            
            <div class="card glass-card p-4">
                <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-info-circle-fill me-2 text-primary"></i>Deskripsi Unit</h5>
                <div class="mb-4 text-muted">
                    {!! nl2br(e($drone->description ?? 'Deskripsi unit belum tersedia.')) !!}
                </div>
                <hr>
                <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-shield-check me-2 text-primary"></i>Ketentuan Sewa</h5>
                <ul class="text-muted lh-lg mb-0">
                    <li><i class="bi bi-check2-circle text-primary me-2"></i>Unit drone dalam kondisi prima dan terkalibrasi.</li>
                    <li><i class="bi bi-check2-circle text-primary me-2"></i>Penyewa wajib mengunggah foto identitas (**KTP/SIM**).</li>
                    <li><i class="bi bi-check2-circle text-primary me-2"></i>Keterlambatan akan dikenakan denda otomatis.</li>
                </ul>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card glass-card shadow-lg sticky-card border-top border-primary border-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold text-dark mb-0">Booking Unit</h5>
                        <div class="text-end">
                            <h4 class="text-primary fw-bold mb-0">Rp {{ number_format($drone->price_per_day, 0, ',', '.') }}</h4>
                            <small class="text-muted">/ hari</small>
                        </div>
                    </div>

                    <div class="barcode-section text-center">
                        <p class="small fw-bold text-dark mb-2">QR Pembayaran Toko</p>
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=PAYMENT-DRONERENT" 
                             alt="QR Code" class="img-fluid bg-white p-2 border mb-2" style="max-width: 150px; border-radius: 10px;">
                        <p class="text-muted mb-0" style="font-size: 0.7rem;">Silakan scan untuk melakukan pembayaran DP/Lunas melalui E-Wallet/M-Banking.</p>
                    </div>

                    <form id="rentForm" action="{{ route('user.rent.store', $drone->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold">Tanggal Mulai</label>
                                <input type="date" name="start_date" class="form-control" required min="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold">Tanggal Selesai</label>
                                <input type="date" name="end_date" class="form-control" required min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Lengkap (KTP)</label>
                            <input type="text" name="identity_name" class="form-control" required value="{{ auth()->user()->name }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">WhatsApp Aktif</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-whatsapp text-success"></i></span>
                                <input type="text" name="whatsapp" class="form-control" placeholder="0812..." required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Foto KTP/SIM</label>
                            <input type="file" name="identity_photo" class="form-control" accept="image/*" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold">Alamat Domisili</label>
                            <textarea name="address" class="form-control" rows="2" required></textarea>
                        </div>
                        
                        <div class="d-grid gap-3">
                            <button type="submit" class="btn btn-primary shadow-sm">
                                <i class="bi bi-cart-check-fill me-2"></i>Ajukan Sewa Sekarang
                            </button>
                            <a href="{{ route('user.dashboard') }}" class="btn-back">
                                <i class="bi bi-arrow-left me-2"></i> Kembali ke Katalog
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.getElementById('rentForm').addEventListener('submit', function(e) {
        e.preventDefault(); // Stop form dulu
        const form = this;

        Swal.fire({
            title: 'Peringatan Penting!',
            text: "JANGAN TELAT MENGEMBALIKAN DRONE KARENA AKAN MENDAPAT TAMBAHAN BIAYA ATAU CHARGE!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#2563eb',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Saya Mengerti',
            cancelButtonText: 'Batal',
            border: 'none',
            borderRadius: '20px'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit(); // Lanjut kirim form kalau klik OK
            }
        });
    });
</script>

</body>
</html>