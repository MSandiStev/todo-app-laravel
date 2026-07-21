{{-- Pakai layout yang sama biar navbar & struktur halaman konsisten --}}
@extends('layouts.app')

@section('content')
{{-- max-w-lg: lebar form dibatasi biar nggak melebar penuh, cocok buat form pendek --}}
<div class="max-w-lg mx-auto">

    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Tambah Kategori</h1>
    </div>

    <div class="bg-white p-6 rounded shadow">
        {{-- Form dikirim POST ke route categories.store (method store() di CategoryController) --}}
        <form action="{{ route('categories.store') }}" method="POST">
            @csrf {{-- wajib: token CSRF, tanpa ini Laravel nolak request (419 error) --}}

            {{-- Input nama kategori --}}
            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-500 mb-1">Nama Kategori</label>
                {{-- old('name'): kalau validasi gagal & redirect balik, input ini otomatis keisi lagi --}}
                {{-- biar user nggak perlu ngetik ulang dari awal --}}
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Misal: Kerja, Kuliah, Pribadi"
                    class="border rounded w-full py-2 px-3 text-sm text-gray-700 focus:outline-none focus:shadow-outline">
                {{-- @error: tampil otomatis kalau field 'name' gagal validasi di controller --}}
                @error('name')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Input warna pakai color picker bawaan browser --}}
            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-500 mb-1">Warna</label>
                {{-- default value #6c757d (abu-abu) kalau belum pernah diisi --}}
                <input type="color" name="color" value="{{ old('color', '#6c757d') }}"
                    class="border rounded h-10 w-20 p-1">
                @error('color')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol submit + tombol batal (link balik ke index) --}}
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Simpan
                </button>
                <a href="{{ route('categories.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2 px-4 rounded">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection