<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - To Do List</title>
    {{-- Tailwind via CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
{{-- Card form diposisikan center layar (horizontal & vertikal) --}}
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-lg shadow-md w-96">
        <h2 class="text-2xl font-bold mb-6 text-center">Login</h2>

        {{-- ===== BLOK ERROR VALIDASI ===== --}}
        {{-- $errors otomatis tersedia di semua view Laravel --}}
        {{-- Di halaman login, error ini berasal dari 2 sumber di AuthController@login: --}}
        {{-- 1. Validasi format (email wajib diisi, format email valid, dst) --}}
        {{-- 2. Pesan "Email atau password salah" kalau Auth::attempt() gagal --}}
        {{-- Keduanya sama-sama masuk ke $errors, jadi ditampilkan dengan cara yang sama --}}
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4 text-sm">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form dikirim POST ke route 'login', diproses AuthController@login --}}
        <form action="{{ route('login') }}" method="POST">
            {{-- Token CSRF wajib di setiap form POST --}}
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Email</label>
                {{-- old('email'): kalau login gagal (misal password salah), --}}
                {{-- email yang tadi diketik tetap muncul lagi, user cuma perlu ngetik ulang password --}}
                {{-- Ini nyambung ke ->onlyInput('email') di AuthController@login --}}
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded px-3 py-2">
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium mb-1">Password</label>
                {{-- Password sengaja TIDAK pakai old() -> selalu dikosongkan lagi tiap gagal, alasan keamanan --}}
                <input type="password" name="password" class="w-full border rounded px-3 py-2">
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Login</button>
        </form>

        {{-- Link ke halaman register, buat user yang belum punya akun --}}
        <p class="text-center text-sm mt-4">Belum punya akun? <a href="{{ route('register') }}" class="text-blue-600">Daftar</a></p>
    </div>
</body>
</html>