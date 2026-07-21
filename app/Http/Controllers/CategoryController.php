<?php
namespace App\Http\Controllers; 

use App\Models\Category; 
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Auth; 

class CategoryController extends Controller 
{
    // Method buat nampilin daftar semua kategori milik user yang login
    public function index()
    {
        // Ambil semua kategori yang user_id-nya sama dengan user yang lagi login,
        $categories = Category::where('user_id', Auth::id())->latest()->get();

        // Kirim data $categories ke view categories/index.blade.php
        return view('categories.index', compact('categories'));
    }

    // Method tambah 
    public function create()
    {
        return view('categories.create'); 
    }

    // Method simpan kategori baru ke database
    public function store(Request $request)
    {

        $validated = $request->validate([
            'name' => 'required|string|max:50', // max 50
            'color' => 'nullable|string|max:7', // max 7 
        ]);

        // Simpan kategori baru ke database
        Category::create([
            'user_id' => Auth::id(), // otomatis isi id user yang lagi login (jadi kategori "milik" dia)
            'name' => $validated['name'], // ambil nama dari input yang udah divalidasi
            'color' => $validated['color'] ?? '#6c757d', // kalau user nggak isi warna, pakai warna default abu-abu
        ]);

        // redirect balik ke halaman daftar kategori + pesan sukses (flash message)
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Method form edit kategori 
    public function edit(Category $category)
    {
        $this->authorizeOwner($category); 

        return view('categories.edit', compact('category')); // kirim data kategori ke form edit biar field-nya otomatis ada
    }

    // Method update
    public function update(Request $request, Category $category)
    {
        $this->authorizeOwner($category);  // memvalidasi hak akses 


        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'color' => 'nullable|string|max:7',
        ]);

        $category->update($validated); // update kategori dengan data baru

        // Redirect balik ke daftar kategori + pesan sukses
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diupdate.');
    }

    // Method hapus
    public function destroy(Category $category)
    {
        $this->authorizeOwner($category); // pastikan yang hapus emang pemilik kategori ini

        $category->delete(); // hapus record dari database

        // Redirect balik ke daftar kategori + pesan sukses
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus.');
    }

    // Method private
    private function authorizeOwner(Category $category): void
    {
        if ($category->user_id !== Auth::id()) {
            abort(403); //tolak akses dari id yang berbeda (error 403 Forbidden)
        }
    }
}