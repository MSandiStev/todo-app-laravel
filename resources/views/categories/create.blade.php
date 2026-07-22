@extends('layouts.app')
{{-- pakai layout utama --}}

@section('content')

<div class="max-w-lg mx-auto">
    {{-- wrapper, lebar dibatasi biar form rapi di tengah --}}

    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Tambah Kategori</h1>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <form action="{{ route('categories.store') }}" method="POST">
            {{-- submit ke CategoryController@store --}}
            @csrf
            {{-- token keamanan wajib untuk form POST --}}

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-500 mb-1">Nama Kategori</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Misal: Kerja, Kuliah, Pribadi"
                    class="border rounded w-full py-2 px-3 text-sm text-gray-700 focus:outline-none focus:shadow-outline">
                {{-- old('name') isi ulang input kalau validasi gagal --}}
                @error('name')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    {{-- pesan error validasi nama --}}
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-500 mb-1">Warna</label>
                <input type="color" name="color" value="{{ old('color', '#6c757d') }}"
                    class="border rounded h-10 w-20 p-1">
                {{-- default abu-abu kalau belum pernah diisi --}}
                @error('color')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    {{-- pesan error validasi warna --}}
                @enderror
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Simpan
                </button>
                {{-- submit form --}}
                <a href="{{ route('categories.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2 px-4 rounded">
                    Batal
                </a>
                {{-- balik ke halaman index tanpa nyimpan --}}
            </div>
        </form>
    </div>
</div>
@endsection