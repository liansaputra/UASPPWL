<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Drone - Admin</title>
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
        .img-thumbnail {
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            padding: 5px;
            background-color: #f1f5f9;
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

<div class="container mt-5 py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Data Drone</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('drones.update', $drone->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label">Kategori</label>
                            <select name="category_id" class="form-select" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ $drone->category_id == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Nama Drone</label>
                                <input type="text" name="name" class="form-control" value="{{ $drone->name }}" required>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label">Merk</label>
                                <input type="text" name="brand" class="form-control" value="{{ $drone->brand }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Harga Sewa / Hari</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="price_per_day" class="form-control" value="{{ $drone->price_per_day }}" required>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label">Status Unit</label>
                                <select name="status" class="form-select" required>
                                    <option value="available" {{ $drone->status == 'available' ? 'selected' : '' }}>Tersedia</option>
                                    <option value="rented" {{ $drone->status == 'rented' ? 'selected' : '' }}>Sedang Disewa</option>
                                    <option value="maintenance" {{ $drone->status == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Deskripsi Drone</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Jelaskan spesifikasi detail drone...">{{ $drone->description }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Foto Unit (Kosongkan jika tidak diganti)</label>
                            <input type="file" name="photo" class="form-control mb-3">
                            <div class="p-3 border rounded-4 bg-light">
                                <small class="text-muted d-block mb-2 fw-bold">FOTO SAAT INI:</small>
                                @if($drone->photo)
                                    <img src="{{ asset('storage/' . $drone->photo) }}" width="150" class="img-thumbnail shadow-sm">
                                @else
                                    <span class="text-muted small italic">Tidak ada foto</span>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex justify-content-between pt-3">
                            <a href="{{ route('drones.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-lg me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                Simpan Perubahan <i class="bi bi-check2-circle ms-1"></i>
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