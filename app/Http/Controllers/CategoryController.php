<?php

namespace App\Http\Controllers; // Namespace standar buat semua controller

use App\Models\Category; // Import model Category biar bisa dipakai di controller ini
use Illuminate\Http\Request; // Import class Request buat nangkep data dari form/HTTP request
use Illuminate\Support\Facades\Auth; // Import facade Auth buat akses data user yang lagi login

class CategoryController extends Controller // Controller ini extends base Controller bawaan Laravel
{
    // Method buat nampilin daftar semua kategori milik user yang login
    public function index()
    {
        // Ambil semua kategori yang user_id-nya sama dengan user yang lagi login,
        // urutkan dari yang paling baru dibuat (latest = orderBy created_at desc)
        $categories = Category::where('user_id', Auth::id())->latest()->get();

        // Kirim data $categories ke view categories/index.blade.php buat ditampilin
        return view('categories.index', compact('categories'));
    }

    // Method buat nampilin form tambah kategori baru
    public function create()
    {
        return view('categories.create'); // Tinggal tampilin form kosong, nggak perlu kirim data apa-apa
    }

    // Method buat proses simpan kategori baru ke database
    public function store(Request $request)
    {
        // Validasi input: name wajib diisi (max 50 karakter),
        // color boleh kosong tapi kalau diisi max 7 karakter (misal "#ffffff")
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'color' => 'nullable|string|max:7',
        ]);

        // Simpan kategori baru ke database
        Category::create([
            'user_id' => Auth::id(), // otomatis isi id user yang lagi login (jadi kategori "milik" dia)
            'name' => $validated['name'], // ambil nama dari input yang udah divalidasi
            'color' => $validated['color'] ?? '#6c757d', // kalau user nggak isi warna, pakai warna default abu-abu
        ]);

        // Setelah tersimpan, redirect balik ke halaman daftar kategori + pesan sukses (flash message)
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Method buat nampilin form edit kategori (Laravel otomatis "nemuin" $category dari id di URL, ini disebut Route Model Binding)
    public function edit(Category $category)
    {
        $this->authorizeOwner($category); // cek dulu, kategori ini emang punya user yang lagi login apa bukan

        return view('categories.edit', compact('category')); // kirim data kategori ke form edit biar field-nya kepre-fill
    }

    // Method buat proses update kategori yang udah ada
    public function update(Request $request, Category $category)
    {
        $this->authorizeOwner($category); // cek kepemilikan lagi, jaga-jaga orang lain coba edit kategori orang

        // Validasi input sama kayak store()
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'color' => 'nullable|string|max:7',
        ]);

        $category->update($validated); // update record kategori ini dengan data baru (name & color)

        // Redirect balik ke daftar kategori + pesan sukses
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diupdate.');
    }

    // Method buat hapus kategori
    public function destroy(Category $category)
    {
        $this->authorizeOwner($category); // pastikan yang hapus emang pemilik kategori ini

        $category->delete(); // hapus record dari database

        // Redirect balik ke daftar kategori + pesan sukses
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus.');
    }

    // Method private (cuma dipakai di dalam controller ini sendiri) buat cek kepemilikan kategori
    private function authorizeOwner(Category $category): void
    {
        // Kalau user_id di kategori BEDA sama id user yang lagi login...
        if ($category->user_id !== Auth::id()) {
            abort(403); // ...langsung tolak akses (error 403 Forbidden), biar user A nggak bisa edit/hapus kategori user B
        }
    }
}