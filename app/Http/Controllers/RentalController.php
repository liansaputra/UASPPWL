<?php

namespace App\Http\Controllers;

use App\Models\Drone;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class RentalController extends Controller
{
    // ================= USER =================

    /**
     * Simpan booking + set pembayaran QRIS
     */
    public function store(Request $request, $drone_id)
    {
        $request->validate([
            'start_date'     => 'required|date|after_or_equal:today',
            'end_date'       => 'required|date|after:start_date',
            'identity_name'  => 'required|string|max:255',
            'whatsapp'       => 'required|string|max:20',
            'address'        => 'required|string',
            'identity_photo' => 'required|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        // 1️⃣ Ambil drone
        $drone = Drone::findOrFail($drone_id);

        // 2️⃣ Cek ketersediaan
        $isBooked = Rental::where('drone_id', $drone_id)
            ->whereIn('status', ['pending', 'confirmed', 'rented'])
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_date', [$request->start_date, $request->end_date])
                      ->orWhereBetween('end_date', [$request->start_date, $request->end_date]);
            })
            ->exists();

        if ($isBooked) {
            return back()->with('date_error', 'Drone sudah dibooking pada tanggal tersebut.');
        }

        // 3️⃣ Hitung durasi & harga
        $start = Carbon::parse($request->start_date);
        $end   = Carbon::parse($request->end_date);
        $duration = $start->diffInDays($end) ?: 1;
        $totalPrice = $duration * $drone->price_per_day;

        // 4️⃣ Upload identitas
        $photoPath = $request->file('identity_photo')
            ->store('identities', 'public');

        // 5️⃣ Simpan rental (QRIS)
        Rental::create([
            'user_id'        => Auth::id(),
            'drone_id'       => $drone->id,
            'start_date'     => $request->start_date,
            'end_date'       => $request->end_date,
            'total_price'    => $totalPrice,

            'identity_name'  => $request->identity_name,
            'whatsapp'       => $request->whatsapp,
            'address'        => $request->address,
            'identity_photo' => $photoPath,

            'payment_method' => 'qris',
            'payment_status' => 'pending',
            'status'         => 'pending',
        ]);

        return redirect()
            ->route('user.rentals.index')
            ->with('success', 'Booking berhasil. Silakan lakukan pembayaran via QRIS.');
    }

    public function userIndex()
    {
        $rentals = Rental::where('user_id', Auth::id())
            ->with('drone')
            ->latest()
            ->get();

        return view('user.rentals.index', compact('rentals'));
    }

    /**
     * Upload bukti pembayaran
     */
    public function uploadPayment(Request $request, $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $rental = Rental::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($rental->payment_proof) {
            Storage::disk('public')->delete($rental->payment_proof);
        }

        $path = $request->file('payment_proof')
            ->store('payments', 'public');

        $rental->update([
            'payment_proof'  => $path,
            'payment_status' => 'paid'
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diupload.');
    }

    public function downloadInvoice($id)
    {
        $rental = Rental::with(['user', 'drone'])
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $pdf = Pdf::loadView('user.rentals.invoice', compact('rental'));
        return $pdf->download('Invoice-Drone-' . $rental->id . '.pdf');
    }

    // ================= ADMIN =================

    public function adminIndex()
    {
        $rentals = Rental::with(['user', 'drone'])
            ->latest()
            ->get();

        return view('admin.rentals.index', compact('rentals'));
    }

    public function updateStatus(Request $request, $id)
    {
        $rental = Rental::with('drone')->findOrFail($id);
        $status = $request->status;
        $penalty = $rental->penalty ?? 0;

        if ($status === 'returned') {
            $actualReturn   = Carbon::now();
            $expectedReturn = Carbon::parse($rental->end_date);

            if ($actualReturn->gt($expectedReturn)) {
                $lateDays = $actualReturn->diffInDays($expectedReturn);
                $penalty  = $lateDays * ($rental->drone->price_per_day + 50000);
            }

            $rental->update([
                'actual_return_date' => $actualReturn->toDateString(),
                'penalty' => $penalty
            ]);

            $rental->drone->update(['status' => 'available']);
        }

        if ($status === 'rented') {
            $rental->drone->update(['status' => 'rented']);
        }

        if ($status === 'cancelled') {
            $rental->drone->update(['status' => 'available']);
        }

        $rental->update(['status' => $status]);

        return back()->with('success', 'Status transaksi berhasil diperbarui!');
    }

    public function report(Request $request)
    {
        $year = $request->get('year', date('Y'));

        $reportData = Rental::whereYear('created_at', $year)
            ->whereIn('status', ['confirmed', 'rented', 'returned'])
            ->selectRaw('
                MONTH(created_at) as month,
                SUM(total_price) as total_sewa,
                SUM(penalty) as total_denda,
                COUNT(*) as total_transaksi
            ')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.rentals.report', compact('reportData', 'year'));
    }
}
