<?php

namespace App\Http\Controllers;

use App\Models\Drone;
use App\Models\Category;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DroneController extends Controller
{
    /**
     * FUNGSI DASHBOARD (Ringkasan)
     */
    public function dashboard()
    {
        $sewa = Rental::whereIn('status', ['confirmed', 'rented', 'returned'])->sum('total_price');
        $denda = Rental::sum('penalty');
        $totalPendapatan = $sewa + $denda;
        $pesananPending = Rental::where('status', 'pending')->count();
        $totalUnit = Drone::count();
        $unitTersedia = Drone::where('status', 'available')->count();
        
        // Mengambil 5 data terbaru tanpa kolom AKSI di view nanti
        $drones = Drone::with('category')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalPendapatan', 'sewa', 'denda', 'pesananPending', 
            'totalUnit', 'unitTersedia', 'drones'
        ));
    }

    /**
     * FUNGSI MANAJEMEN DRONE (Halaman yang ada tombol TAMBAH)
     */
    public function index()
    {
        // Mengambil semua drone untuk dikelola
        $drones = Drone::with('category')->latest()->get();
        return view('admin.drones.index', compact('drones'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.drones.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required',
            'brand'         => 'required',
            'category_id'   => 'required',
            'price_per_day' => 'required|numeric',
            'description'   => 'nullable|string', 
            'photo'         => 'required|image|mimes:jpg,png,jpeg|max:2048' 
        ]);

        $data = $request->all();
        $data['status'] = 'available';

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('drones', 'public');
        }

        Drone::create($data);
        return redirect()->route('drones.index')->with('success', 'Drone berhasil ditambahkan!');
    }

    public function edit(Drone $drone)
    {
        $categories = Category::all();
        return view('admin.drones.edit', compact('drone', 'categories'));
    }

    public function update(Request $request, Drone $drone)
    {
        $request->validate([
            'name'          => 'required',
            'brand'         => 'required',
            'category_id'   => 'required',
            'price_per_day' => 'required|numeric',
            'status'        => 'required|in:available,rented,maintenance',
            'description'   => 'nullable|string', 
            'photo'         => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('photo')) {
            if ($drone->photo) {
                Storage::disk('public')->delete($drone->photo);
            }
            $data['photo'] = $request->file('photo')->store('drones', 'public');
        }

        $drone->update($data);
        return redirect()->route('drones.index')->with('success', 'Drone berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $drone = Drone::findOrFail($id);
        
        if ($drone->rentals()->exists()) {
            return back()->with('error', 'Drone tidak bisa dihapus karena memiliki riwayat transaksi!');
        }

        if ($drone->photo) {
            Storage::disk('public')->delete($drone->photo);
        }

        $drone->delete();
        return redirect()->route('drones.index')->with('success', 'Drone berhasil dihapus');
    }

    public function show($id)
    {
        $drone = Drone::with('category')->findOrFail($id);
        return view('user.detail', compact('drone'));
    }
}