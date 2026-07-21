@extends('layouts.app') {{-- pakai layout utama app --}}

@section('content')
<div class="max-w-lg mx-auto">

    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Edit Kategori</h1>
    </div>

    <div class="bg-white p-6 rounded shadow">
        {{-- Berbeda dari create: action-nya perlu id kategori yang mau diedit --}}
        {{-- $category dikirim dari CategoryController@edit lewat compact('category') --}}
        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @csrf {{-- token keamanan wajib di semua form POST/PUT/DELETE Laravel --}}

            {{-- HTML form nggak support method PUT, jadi di-spoof pakai @method --}}
            {{-- ini yang bikin request masuk ke method update() bukan store() --}}
            @method('PUT')

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-500 mb-1">Nama Kategori</label>
                {{-- old('name', $category->name): --}}
                {{-- prioritas 1: value lama dari input kalau validasi gagal --}}
                {{-- prioritas 2 (default): nama kategori yang sudah tersimpan di database --}}
                <input type="text" name="name" value="{{ old('name', $category->name) }}"
                    class="border rounded w-full py-2 px-3 text-sm text-gray-700 focus:outline-none focus:shadow-outline">
                {{-- tampilin pesan error validasi khusus field "name" (kalau ada) --}}
                @error('name')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-500 mb-1">Warna</label>
                {{-- input type="color" nampilin color picker bawaan browser, value-nya format hex (#rrggbb) --}}
                {{-- sama polanya: pakai warna tersimpan sebagai default, fallback abu-abu kalau null --}}
                <input type="color" name="color" value="{{ old('color', $category->color ?? '#6c757d') }}"
                    class="border rounded h-10 w-20 p-1">
                @error('color')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-2">
                {{-- submit form -> kirim request PUT ke categories.update --}}
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Update
                </button>
                {{-- link biasa, cuma balik ke daftar kategori tanpa nyimpen apa-apa --}}
                <a href="{{ route('categories.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2 px-4 rounded">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection