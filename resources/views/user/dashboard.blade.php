<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - DroneRent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --primary-color: #2563eb;
            --dark-color: #0f172a;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-image: url('https://images.unsplash.com/photo-1508614589041-895b88991e3e?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(15, 23, 42, 0.65); 
            z-index: -1;
        }

        .navbar {
            background-color: rgba(15, 23, 42, 0.95) !important;
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        /* DRONE CARD */
        .drone-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(5px);
        }
        .drone-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 1);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }
        .img-container { height: 200px; overflow: hidden; position: relative; }
        .img-container img { object-fit: cover; height: 100%; width: 100%; }
        
        .section-title {
            color: white;
            font-weight: 800;
            border-left: 5px solid var(--primary-color);
            padding-left: 15px;
        }

        .map-container {
            border-radius: 24px;
            overflow: hidden;
            border: 4px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .accordion-item {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px !important;
            margin-bottom: 10px;
            border: none;
            overflow: hidden;
        }
        
        .accordion-button:not(.collapsed) {
            background-color: var(--primary-color);
            color: white;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
            <i class="bi bi-airplane-fill me-2 text-primary"></i>DRONERENT
        </a>
        <div class="d-flex align-items-center gap-3">
            <span class="text-white d-none d-md-inline small">Halo, <strong>{{ Auth::user()->name }}</strong></span>
            <a href="{{ route('user.rentals.index') }}" class="btn btn-outline-light btn-sm rounded-pill px-3">Riwayat Sewa</a>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button class="btn btn-danger btn-sm rounded-pill px-3">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container mt-5">
    
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="section-title">Pilih Drone Untuk Anda</h2>
            <p class="fw-medium text-white-50">Unit terbaik siap terbang untuk dokumentasi Anda.</p>
        </div>
    </div>

    <div class="row mb-5">
        @forelse($drones as $drone)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card drone-card h-100 shadow-sm">
                <div class="img-container">
                    <span class="category-badge" style="position: absolute; top: 15px; left: 15px; background: var(--primary-color); color: white; padding: 4px 12px; border-radius: 50px; font-size: 0.7rem; font-weight: 700; z-index: 10;">
                        {{ $drone->category->name }}
                    </span>
                    <img src="{{ $drone->photo ? asset('storage/' . $drone->photo) : 'https://images.unsplash.com/photo-1507582020474-9a35b7d455d9?auto=format&fit=crop&q=80&w=800' }}" alt="{{ $drone->name }}">
                </div>
                <div class="card-body d-flex flex-column">
                    <h5 class="fw-bold mb-1">{{ $drone->name }}</h5>
                    <p class="text-muted small mb-3"><i class="bi bi-tag"></i> {{ $drone->brand }}</p>
                    <div class="mt-auto">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <span class="text-primary fw-bold fs-5">Rp {{ number_format($drone->price_per_day, 0, ',', '.') }}</span>
                                <small class="text-muted">/hari</small>
                            </div>
                            <span class="badge {{ $drone->status == 'available' ? 'bg-success' : 'bg-danger' }} rounded-pill">
                                {{ ucfirst($drone->status) }}
                            </span>
                        </div>
                        <a href="{{ route('user.drone.detail', $drone->id) }}" class="btn btn-dark w-100 rounded-pill">
                            Cek Ketersediaan <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <h4 class="text-white opacity-75">Belum ada drone tersedia saat ini.</h4>
        </div>
        @endforelse
    </div>

    <div class="row mt-5 pt-4">
        <div class="col-lg-8 mb-4">
            <h3 class="text-white fw-bold mb-4"><i class="bi bi-geo-alt-fill text-primary me-2"></i>Lokasi Workshop Kami</h3>
            <div class="map-container mb-3">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126906.1264443916!2d106.72149814457788!3d-6.287752494801198!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f1f0227702b7%3A0x30157662fe424d0!2sJakarta%20Selatan%2C%20Kota%20Jakarta%20Selatan%2C%20Daerah%20Khusus%20Ibukota%20Jakarta!5e0!3m2!1sid!2sid!4v1705500000000!5m2!1sid!2sid" 
                    width="100%" height="380" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
            <div class="text-end">
                <a href="https://maps.google.com/?cid=4152548646971264258&g_mp=Cidnb29nbGUubWFwcy5wbGFjZXMudjEuUGxhY2VzLlNlYXJjaFRleHQ" target="_blank" class="btn btn-outline-info btn-sm rounded-pill px-3">
                    <i class="bi bi-map me-1"></i> Buka di Google Maps
                </a>
            </div>
        </div>
        
        <div class="col-lg-4 mb-4">
            <h3 class="text-white fw-bold mb-4"><i class="bi bi-question-circle-fill text-primary me-2"></i>Bantuan & FAQ</h3>
            <div class="accordion shadow-sm" id="faqUser">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#q1">
                            Bagaimana cara menyewa?
                        </button>
                    </h2>
                    <div id="q1" class="accordion-collapse collapse show" data-bs-parent="#faqUser">
                        <div class="accordion-body">
                            Pilih unit drone yang Anda inginkan, klik <strong>Cek Ketersediaan</strong>, lalu isi form penyewaan dan lakukan pembayaran sesuai instruksi.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#q2">
                            Apa saja jaminannya?
                        </button>
                    </h2>
                    <div id="q2" class="accordion-collapse collapse" data-bs-parent="#faqUser">
                        <div class="accordion-body">
                            Penyewa wajib menjaminkan kartu identitas asli (KTP atau SIM) selama masa peminjaman berlangsung.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#q3">
                            Ketentuan Denda?
                        </button>
                    </h2>
                    <div id="q3" class="accordion-collapse collapse" data-bs-parent="#faqUser">
                        <div class="accordion-body">
                            Keterlambatan pengembalian akan dikenakan denda tambahan sesuai dengan tarif harian atau kebijakan yang berlaku.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="text-center py-5 mt-5 border-top border-white border-opacity-10">
    <p class="mb-0 text-white-50 small">© 2024 DroneRent. High Performance Quality.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>