@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded shadow mt-6">
    <h1 class="text-xl font-bold mb-4">Edit Tugas</h1>

    <form action="{{ route('todos.update', $todo->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Tugas:</label>
            <input type="text" name="title" value="{{ old('title', $todo->title) }}" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Kategori:</label>
            {{-- name harus "category_id" (bukan "category"), karena kolom di DB & controller pakai category_id --}}
            <select name="category_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <option value="">-- Pilih Kategori (opsional) --</option>
                {{-- $categories formatnya id => name (dari Category::pluck('name','id') di controller) --}}
                @foreach($categories ?? [] as $id => $name)
                    {{-- old('category_id', $todo->category_id): --}}
                    {{-- kalau ada error validasi, pakai input lama; kalau nggak, pakai category_id yang tersimpan di todo ini --}}
                    <option value="{{ $id }}" {{ old('category_id', $todo->category_id) == $id ? 'selected' : '' }}>{{ $name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Prioritas:</label>
            <select name="priority" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <option value="rendah" {{ old('priority', $todo->priority) == 'rendah' ? 'selected' : '' }}>Rendah</option>
                <option value="sedang" {{ old('priority', $todo->priority) == 'sedang' ? 'selected' : '' }}>Sedang</option>
                <option value="tinggi" {{ old('priority', $todo->priority) == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="flex items-center">
                <input type="checkbox" name="is_completed" value="1" {{ $todo->is_completed ? 'checked' : '' }} class="mr-2">
                <span class="text-sm text-gray-700 font-bold">Sudah Selesai</span>
            </label>
        </div>

        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update Tugas</button>
    </form>

    <div class="mt-4">
        <a href="{{ route('dashboard') }}" class="text-blue-600 hover:underline">← Kembali ke Dashboard</a>
    </div>
</div>
@endsection