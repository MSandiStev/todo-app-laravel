<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To Do List App</title>
    {{-- Tailwind CSS via CDN, jadi tidak perlu install/compile npm build --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    {{-- @auth: seluruh navbar ini cuma muncul kalau user lagi login --}}
    {{-- Kalau belum login (misal masih di halaman /login atau /register), navbar ini tidak dirender sama sekali --}}
    @auth
    <nav class="bg-white shadow px-6 py-4 flex justify-between items-center">
        {{-- Logo / nama app, sekaligus jadi link ke dashboard --}}
        <a href="{{ route('dashboard') }}" class="font-bold text-lg text-blue-600">To Do List</a>

        {{-- ===== Menu navigasi utama ===== --}}
        {{-- Ditaruh di tengah antara logo dan info user --}}
        <div class="flex items-center gap-6 text-sm font-semibold">
            {{-- Link ke Dashboard --}}
            {{-- request()->routeIs('dashboard') ngecek apakah halaman yang lagi dibuka adalah route 'dashboard' --}}
            {{-- kalau iya, warnanya biru tua (nandain halaman aktif); kalau bukan, abu-abu dengan hover biru --}}
            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'text-blue-600' : 'text-gray-600 hover:text-blue-600' }}">
                Dashboard
            </a>

            {{-- Link ke halaman Kategori --}}
            {{-- routeIs('categories.*') pakai wildcard (*) biar semua route kategori --}}
            {{-- (index, create, edit) dianggap "aktif" dan tetap kasih warna biru --}}
            {{-- Ini penting karena Route::resource('categories', ...) generate banyak nama route --}}
            {{-- sekaligus: categories.index, categories.create, categories.edit, dst --}}
            <a href="{{ route('categories.index') }}"
               class="{{ request()->routeIs('categories.*') ? 'text-blue-600' : 'text-gray-600 hover:text-blue-600' }}">
                Kategori
            </a>
        </div>
        {{-- ===== Akhir menu navigasi ===== --}}

        {{-- Bagian kanan: info user yang login + tombol logout --}}
        <div class="flex items-center gap-4">
            {{-- Auth::user()->name ambil nama user yang sedang login dari session --}}
            <span class="text-gray-600">Halo, {{ Auth::user()->name }}</span>

            {{-- Logout pakai form method POST, bukan link <a> biasa --}}
            {{-- Alasan: logout mengubah state (menghapus session), jadi harus lewat POST, bukan GET --}}
            <form action="{{ route('logout') }}" method="POST">
                {{-- @csrf wajib ada di setiap form POST/PUT/DELETE di Laravel --}}
                {{-- Ini token keamanan untuk mencegah serangan CSRF (Cross-Site Request Forgery) --}}
                @csrf
                <button type="submit" class="text-red-500 hover:underline">Logout</button>
            </form>
        </div>
    </nav>
    @endauth

    <main class="p-6">
        {{-- Notifikasi sukses (flash message) --}}
        {{-- session('success') ini muncul cuma SEKALI setelah suatu aksi berhasil --}}
        {{-- Contoh: setelah register, kita kirim ->with('success', 'Registrasi berhasil!') --}}
        {{-- Laravel otomatis menghapus data ini setelah ditampilkan sekali (makanya disebut "flash") --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- @yield('content'): ini adalah "slot" kosong yang akan diisi oleh halaman lain --}}
        {{-- Setiap view yang pakai @extends('layouts.app') wajib punya @section('content') ... @endsection --}}
        {{-- Ini konsep Blade Layout Inheritance: satu template induk dipakai berulang oleh banyak halaman --}}
        @yield('content')
    </main>

</body>
</html>