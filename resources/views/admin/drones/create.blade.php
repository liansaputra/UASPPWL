<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Drone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { 
            background-color: #f1f5f9; 
            font-family: 'Inter', sans-serif; 
            color: #1e293b;
        }
        .container { max-width: 900px; }
        .card { border-radius: 20px; border: none; overflow: hidden; }
        .card-header { 
            background: #0f172a !important; 
            padding: 20px 25px;
            border: none;
        }
        .card-header h5 {
            font-weight: 700;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
        }
        .card-body { padding: 35px; background: #ffffff; }
        .form-label {
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748b;
            margin-bottom: 8px;
        }
        .form-control, .form-select {
            border-radius: 12px;
            padding: 12px 15px;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            transition: all 0.3s;
        }
        .form-control:focus, .form-select:focus {
            background-color: #fff;
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }
        .input-group-text {
            border-radius: 12px 0 0 12px;
            background-color: #e2e8f0;
            border: 1px solid #e2e8f0;
            font-weight: 600;
        }
        .btn-primary { 
            background: #2563eb; border: none; border-radius: 50px; 
            padding: 12px 30px; font-weight: 600; transition: all 0.3s;
        }
        .btn-primary:hover {
            background: #1d4ed8; transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);
        }
        .btn-secondary { 
            background: #f1f5f9; color: #475569; border: none;
            border-radius: 50px; padding: 12px 30px; font-weight: 600;
        }
    </style>
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-cpu me-2"></i> Form Tambah Drone Baru</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('drones.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Drone</label>
                                <input type="text" name="name" class="form-control" placeholder="Contoh: Mavic 3 Pro" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Merk</label>
                                <input type="text" name="brand" class="form-control" placeholder="Contoh: DJI" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kategori</label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Harga Sewa / Hari</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="price_per_day" class="form-control" placeholder="0" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Foto Drone</label>
                            <input type="file" name="photo" class="form-control" accept="image/*">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi Drone</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Jelaskan spesifikasi detail drone (contoh: resolusi kamera, waktu terbang, paket yang didapat, dll)"></textarea>
                        </div>

                        <input type="hidden" name="status" value="tersedia">

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('drones.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                Simpan Drone <i class="bi bi-check-lg ms-1"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>