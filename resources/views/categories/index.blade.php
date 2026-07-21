{{-- Mewarisi layout utama aplikasi (navbar, wrapper HTML, dll) --}}
@extends('layouts.app')

{{-- Isi konten ini akan disisipkan ke bagian @yield('content') di layout --}}
@section('content')
<div class="max-w-4xl mx-auto">

    {{-- Baris judul halaman --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Kategori Task</h1>
    </div>

    {{-- Card utama pembungkus konten (putih, rounded, shadow) --}}
    <div class="bg-white p-6 rounded shadow">

        {{-- Tampilkan pesan sukses kalau ada session('success') dari controller --}}
        {{-- Ini muncul setelah redirect dari store/update/destroy --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        {{-- Tombol menuju form tambah kategori (route: categories.create) --}}
        <div class="mb-4">
            <a href="{{ route('categories.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Tambah Kategori
            </a>
        </div>

        {{-- Wrapper biar tabel bisa di-scroll horizontal kalau layar kecil --}}
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 border">

                {{-- Header tabel --}}
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Warna</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Kategori</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    {{-- @forelse: loop kalau data ada, kalau kosong lompat ke @empty --}}
                    {{-- $index dipakai buat nomor urut (dimulai dari 0, makanya +1 di bawah) --}}
                    @forelse($categories as $index => $category)
                    <tr>
                        {{-- Nomor urut baris --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $index + 1 }}</td>

                        {{-- Lingkaran kecil menampilkan warna kategori --}}
                        {{-- style="background-color" diisi langsung dari kolom color di database --}}
                        {{-- fallback '#6c757d' (abu-abu) kalau color kosong/null --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <span class="inline-block w-5 h-5 rounded-full border" style="background-color: {{ $category->color ?? '#6c757d' }}"></span>
                        </td>

                        {{-- Nama kategori, dibungkus badge rounded biar konsisten sama style dashboard --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-indigo-100 text-indigo-800">
                                {{ $category->name }}
                            </span>
                        </td>

                        {{-- Kolom aksi: link Edit + form Hapus --}}
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                            {{-- Link ke halaman edit, passing id kategori ke route --}}
                            <a href="{{ route('categories.edit', $category->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>

                            {{-- Form hapus kategori. HTML form cuma bisa GET/POST, --}}
                            {{-- makanya perlu @method('DELETE') buat spoof method DELETE ke Laravel --}}
                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline-block">
                                @csrf {{-- token keamanan wajib ada di setiap form POST Laravel --}}
                                @method('DELETE') {{-- kasih tau Laravel ini request DELETE, bukan POST biasa --}}
                                {{-- confirm() nge-pop up dialog konfirmasi browser sebelum submit --}}
                                <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Yakin mau dihapus? Task yang pakai kategori ini bakal kehilangan kategorinya, bray!')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    {{-- Ditampilkan kalau $categories kosong --}}
                    @empty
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