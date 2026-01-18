<!DOCTYPE html>
<html>
<head>
    <title>Invoice #{{ $rental->id }}</title>
    <style>
        /* CSS UPDATE UNTUK INVOICE PROFESIONAL */
        body { 
            font-family: 'Helvetica', 'Arial', sans-serif; 
            font-size: 13px; 
            line-height: 1.5; 
            color: #334155;
            margin: 0;
            padding: 20px;
        }
        .header { 
            text-align: center; 
            margin-bottom: 40px; 
            border-bottom: 3px solid #0f172a; 
            padding-bottom: 20px; 
        }
        .header h2 { 
            margin: 0; 
            color: #0f172a; 
            font-size: 24px; 
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .header p { 
            margin: 5px 0 0; 
            color: #64748b; 
            font-size: 14px; 
        }
        .details { 
            margin-bottom: 30px; 
            width: 100%; 
            border-spacing: 0;
        }
        .details td { 
            padding: 5px 0; 
            vertical-align: top;
        }
        .table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px; 
        }
        .table th { 
            background-color: #f8fafc; 
            color: #475569;
            border: 1px solid #e2e8f0; 
            padding: 12px; 
            text-align: left; 
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .table td { 
            border: 1px solid #e2e8f0; 
            padding: 12px; 
            text-align: left; 
            color: #1e293b;
        }
        .total-section { 
            text-align: right; 
            margin-top: 40px; 
            padding-right: 10px;
        }
        .total-section p { 
            margin: 5px 0; 
            font-size: 14px; 
            color: #64748b;
        }
        .total-section hr { 
            border: none;
            border-top: 1px solid #e2e8f0;
            margin: 15px 0 15px auto;
            width: 250px;
        }
        .total-section h3 { 
            margin: 0; 
            color: #0f172a; 
            font-size: 20px;
        }
        .footer { 
            margin-top: 80px; 
            font-size: 11px; 
            text-align: center; 
            color: #94a3b8; 
            border-top: 1px solid #f1f5f9;
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>INVOICE PENYEWAAN DRONE</h2>
        <p>DroneRent Indonesia - Profesional Drone Services</p>
    </div>

    <table class="details">
        <tr>
            <td>
                <strong>Nama Penyewa:</strong><br>
                <span style="font-size: 16px; color: #0f172a;">{{ $rental->user->name }}</span>
            </td>
            <td style="text-align: right;">
                <strong>ID Transaksi:</strong> <span style="color: #2563eb;">#{{ $rental->id }}</span><br>
                <strong>Tanggal Cetak:</strong> {{ date('d/m/Y') }}
            </td>
        </tr>
        <tr>
            <td><strong>Email:</strong> {{ $rental->user->email }}</td>
            <td style="text-align: right;"><strong>Status:</strong> <span style="text-transform: uppercase; font-weight: bold;">{{ $rental->status }}</span></td>
        </tr>
    </table>

    <table class="table">
        <thead>
            <tr>
                <th>Unit Drone</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Harga/Hari</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <strong style="color: #0f172a;">{{ $rental->drone->name }}</strong><br>
                    <small style="color: #64748b;">Brand: {{ $rental->drone->brand }}</small>
                </td>
                <td>{{ date('d M Y', strtotime($rental->start_date)) }}</td>
                <td>{{ date('d M Y', strtotime($rental->end_date)) }}</td>
                <td>Rp {{ number_format($rental->drone->price_per_day) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="total-section">
        <p>Biaya Sewa: <strong>Rp {{ number_format($rental->total_price) }}</strong></p>
        <p>Denda Keterlambatan: <strong style="color: #ef4444;">Rp {{ number_format($rental->penalty) }}</strong></p>
        <hr>
        <h3>Total Bayar: <span style="color: #2563eb;">Rp {{ number_format($rental->total_price + $rental->penalty) }}</span></h3>
    </div>

    <div class="footer">
        <p>Terima kasih telah menggunakan jasa layanan kami. Harap simpan invoice ini sebagai bukti sah.</p>
        <p>&copy; {{ date('Y') }} DroneRent Indonesia. All rights reserved.</p>
    </div>
</body>
</html>