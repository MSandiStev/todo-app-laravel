@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto">
    {{-- wrapper lebar form --}}

    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Edit Kategori</h1>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            {{-- action butuh id kategori yang mau diedit --}}
            @csrf
            @method('PUT')
            {{-- spoof method jadi PUT, biar masuk ke update() bukan store() --}}

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-500 mb-1">Nama Kategori</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}"
                    class="border rounded w-full py-2 px-3 text-sm text-gray-700 focus:outline-none focus:shadow-outline">
                {{-- old() duluan (kalau validasi gagal), fallback ke data lama di DB --}}
                @error('name')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    {{-- pesan error nama --}}
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-500 mb-1">Warna</label>
                <input type="color" name="color" value="{{ old('color', $category->color ?? '#6c757d') }}"
                    class="border rounded h-10 w-20 p-1">
                {{-- sama, prioritas: old() > warna tersimpan > default abu-abu --}}
                @error('color')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    {{-- pesan error warna --}}
                @enderror
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Update
                </button>
                {{-- submit -> PUT ke categories.update --}}
                <a href="{{ route('categories.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2 px-4 rounded">
                    Batal
                </a>
                {{-- balik ke index tanpa nyimpan --}}
            </div>
        </form>
    </div>
</div>
@endsection