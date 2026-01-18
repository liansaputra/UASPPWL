<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        Category::create($request->all());
        return back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $category->update($request->all());
        return back()->with('success', 'Kategori berhasil diupdate!');
    }

  public function destroy($id)
{
    $category = \App\Models\Category::findOrFail($id);

    // 1. Cek apakah ada drone di dalam kategori ini
    if ($category->drones()->exists()) {
        
        // 2. Cek apakah drone-drone tersebut punya riwayat sewa
        // Ini untuk memastikan alasan error yang lebih spesifik
        return back()->withErrors([
            'error' => "Kategori '{$category->name}' tidak bisa dihapus karena masih memiliki unit drone yang terikat dengan riwayat transaksi penyewaan."
        ]);
    }

    $category->delete();
    return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus');
}
}