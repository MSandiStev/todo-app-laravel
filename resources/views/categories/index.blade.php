@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    {{-- wrapper lebar konten --}}

    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Kategori Task</h1>
    </div>

    <div class="bg-white p-6 rounded shadow">
        {{-- card pembungkus --}}

        @if(session('success'))
            {{-- notif sukses setelah redirect dari store/update/destroy --}}
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <div class="mb-4">
            <a href="{{ route('categories.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Tambah Kategori
                {{-- link ke form tambah --}}
            </a>
        </div>

        <div class="overflow-x-auto">
            {{-- biar tabel bisa scroll di layar kecil --}}
            <table class="min-w-full divide-y divide-gray-200 border">

                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Warna</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Kategori</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($categories as $index => $category)
                    {{-- loop data, $index buat nomor urut --}}
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $index + 1 }}</td>
                        {{-- nomor urut mulai dari 1 --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <span class="inline-block w-5 h-5 rounded-full border" style="background-color: {{ $category->color ?? '#6c757d' }}"></span>
                            {{-- bulatan warna, fallback abu-abu kalau null --}}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-indigo-100 text-indigo-800">
                                {{ $category->name }}
                            </span>
                            {{-- nama kategori dalam badge --}}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                            <a href="{{ route('categories.edit', $category->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                            {{-- link ke form edit --}}
                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline-block">
                                @csrf 
                                @method('DELETE') 
                                {{-- spoof method jadi DELETE --}}
                                <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Yakin mau dihapus? Task yang pakai kategori ini bakal kehilangan kategorinya, bray!')">Hapus</button>
                                {{-- confirm() minta konfirmasi dulu sebelum submit --}}
                            </form>
                        </td>
                    </tr>
                    @empty
                    {{-- tampil kalau data kosong --}}
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">
                            Belum ada kategori. Yuk tambah dulu.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection