<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - To Do List</title>
    {{-- Tailwind via CDN, langsung pakai class utility tanpa perlu build/compile --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
{{-- flex items-center justify-center min-h-screen: bikin card form-nya selalu di tengah layar (horizontal & vertikal) --}}
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-lg shadow-md w-96">
        <h2 class="text-2xl font-bold mb-6 text-center">Daftar Akun</h2>

        {{-- ===== BLOK ERROR VALIDASI ===== --}}
        {{-- $errors adalah variabel yang OTOMATIS tersedia di semua view Laravel --}}
        {{-- Berisi pesan error dari Validator::make() di AuthController@register kalau validasi gagal --}}
        {{-- $errors->any() -> cek apakah ada error sama sekali --}}
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4 text-sm">
                <ul>
                    {{-- Looping semua pesan error dan ditampilkan satu-satu --}}
                    {{-- Contoh isinya: "Email sudah terdaftar", "Password minimal 6 karakter", dll --}}
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form dikirim dengan method POST ke route 'register' --}}
        {{-- Method GET untuk 'register' nampilin form ini, method POST yang diproses AuthController@register --}}
        <form action="{{ route('register') }}" method="POST">
            {{-- Token keamanan CSRF, wajib ada di setiap form POST Laravel --}}
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Nama</label>
                {{-- old('name'): kalau validasi gagal & form di-reload, value yang sudah diisi user --}}
                {{-- tetap muncul lagi (tidak perlu ketik ulang dari nol) --}}
                {{-- Ini terisi karena di controller kita pakai ->withInput() --}}
                <input type="text" name="name" value="{{ old('name') }}" class="w-full border rounded px-3 py-2">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Email</label>
                {{-- Sama seperti nama, email juga di-retain pakai old() kalau gagal validasi --}}
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded px-3 py-2">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Password</label>
                {{-- Password TIDAK pakai old() -> alasan keamanan --}}
                {{-- Password tidak pernah dikirim balik ke form meskipun validasi gagal --}}
                <input type="password" name="password" class="w-full border rounded px-3 py-2">
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium mb-1">Konfirmasi Password</label>
                {{-- name="password_confirmation" -> ini PENTING, namanya harus persis begini --}}
                {{-- Laravel otomatis mencocokkan field ini dengan "password" saat rule validasi 'confirmed' dipakai --}}
                {{-- (lihat di AuthController: 'password' => 'required|string|min:6|confirmed') --}}
                <input type="password" name="password_confirmation" class="w-full border rounded px-3 py-2">
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Daftar</button>
        </form>

        {{-- Link ke halaman login, buat user yang sudah punya akun --}}
        <p class="text-center text-sm mt-4">Sudah punya akun? <a href="{{ route('login') }}" class="text-blue-600">Login</a></p>
    </div>
</body>
</html>