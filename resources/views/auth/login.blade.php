<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - To Do List</title>
    {{-- Tailwind via CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- ============================================================
         TAMBAHAN: Style khusus untuk mempercantik & menambah interaktivitas.
         Tidak ada class/markup lama yang dihapus, ini murni styling tambahan
         yang menempel ke selector/name/class yang SUDAH ada di HTML di bawah.
         ============================================================ --}}
    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes popIn {
            0%   { opacity: 0; transform: scale(0.92); }
            100% { opacity: 1; transform: scale(1); }
        }
        @keyframes shake {
            10%, 90% { transform: translateX(-1px); }
            20%, 80% { transform: translateX(2px); }
            30%, 50%, 70% { transform: translateX(-4px); }
            40%, 60% { transform: translateX(4px); }
        }
        @keyframes softPulseBg {
            0%   { background-position: 0% 50%; }
            50%  { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Background body diberi gradasi lembut & bergerak halus, tanpa mengubah class bg-gray-100 aslinya */
        body.bg-gray-100 {
            background: linear-gradient(120deg, #eff6ff, #f8fafc, #eef2ff, #f8fafc);
            background-size: 300% 300%;
            animation: softPulseBg 12s ease infinite;
        }

        /* Card login */
        .bg-white.p-8.rounded-lg.shadow-md.w-96 {
            animation: fadeInUp .4s ease;
            box-shadow: 0 20px 45px -20px rgba(30, 64, 175, 0.35);
        }

        /* Judul: tambah ikon kecil di depan tanpa mengubah teks "Login" aslinya */
        h2.text-2xl.font-bold.mb-6.text-center::before {
            content: "🔐";
            display: block;
            font-size: 1.75rem;
            margin-bottom: .25rem;
        }

        /* Blok error validasi: sedikit "pop" biar kelihatan, tambah ikon */
        .bg-red-100.text-red-700.px-4.py-2.rounded.mb-4.text-sm {
            animation: shake .4s ease, popIn .25s ease;
            border: 1px solid #fecaca;
        }
        .bg-red-100.text-red-700.px-4.py-2.rounded.mb-4.text-sm ul {
            list-style: none;
            padding-left: 0;
        }
        .bg-red-100.text-red-700.px-4.py-2.rounded.mb-4.text-sm li::before {
            content: "⚠️ ";
        }

        /* Input email & password: transisi fokus + status validasi ringan */
        input[name="email"], input[name="password"] {
            transition: box-shadow .15s ease, border-color .15s ease, transform .08s ease;
        }
        input[name="email"]:focus, input[name="password"]:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
        }
        input[name="email"].field-valid { border-color: #22c55e; }
        input[name="email"].field-invalid { border-color: #ef4444; animation: shake .35s ease; }

        /* Wrapper password (baru) supaya tombol show/hide bisa menempel di kanan input */
        .password-field-wrapper {
            position: relative;
        }
        .password-field-wrapper input[name="password"] {
            padding-right: 2.5rem;
        }
        #togglePasswordBtn {
            position: absolute;
            right: .6rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            font-size: .95rem;
            color: #9ca3af;
            transition: color .15s ease;
            line-height: 1;
        }
        #togglePasswordBtn:hover { color: #4b5563; }

        /* Indikator Caps Lock (baru) */
        #capsLockWarning {
            display: none;
            font-size: .72rem;
            color: #b45309;
            margin-top: .35rem;
            animation: fadeInUp .2s ease;
        }
        #capsLockWarning.show { display: block; }

        /* Pesan format email tidak valid (baru, murni UX klien) */
        #emailHint {
            display: none;
            font-size: .72rem;
            color: #ef4444;
            margin-top: .35rem;
            animation: fadeInUp .2s ease;
        }
        #emailHint.show { display: block; }

        /* Tombol submit */
        button[type="submit"] {
            transition: transform .15s ease, box-shadow .2s ease, opacity .2s ease;
        }
        button[type="submit"]:hover:not(:disabled) {
            transform: translateY(-1px);
            box-shadow: 0 10px 20px -8px rgba(37,99,235,0.5);
        }
        button[type="submit"]:active:not(:disabled) { transform: translateY(0) scale(0.98); }
        button[type="submit"]:disabled { opacity: .7; cursor: not-allowed; }

        /* Link daftar */
        p.text-center.text-sm.mt-4 a.text-blue-600 {
            transition: color .15s ease;
            font-weight: 600;
        }
        p.text-center.text-sm.mt-4 a.text-blue-600:hover {
            text-decoration: underline;
        }

        /* Label field: sedikit lebih rapi transisinya saat fokus (opsional halus) */
        label.block.text-sm.font-medium.mb-1 {
            transition: color .15s ease;
        }
    </style>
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
        <form action="{{ route('login') }}" method="POST" id="loginForm">
            {{-- Token CSRF wajib di setiap form POST --}}
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Email</label>
                {{-- old('email'): kalau login gagal (misal password salah), --}}
                {{-- email yang tadi diketik tetap muncul lagi, user cuma perlu ngetik ulang password --}}
                {{-- Ini nyambung ke ->onlyInput('email') di AuthController@login --}}
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded px-3 py-2" id="emailInput" autocomplete="username">
                {{-- TAMBAHAN: hint validasi format email, murni klien, tidak menggantikan validasi server --}}
                <p id="emailHint">Format email sepertinya belum valid.</p>
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium mb-1">Password</label>
                {{-- Password sengaja TIDAK pakai old() -> selalu dikosongkan lagi tiap gagal, alasan keamanan --}}
                {{-- TAMBAHAN: dibungkus div supaya tombol show/hide password bisa menempel di kanan input --}}
                <div class="password-field-wrapper">
                    <input type="password" name="password" class="w-full border rounded px-3 py-2" id="passwordInput" autocomplete="current-password">
                    <button type="button" id="togglePasswordBtn" tabindex="-1" title="Tampilkan/sembunyikan password">👁️</button>
                </div>
                {{-- TAMBAHAN: peringatan kalau Caps Lock aktif saat mengisi password --}}
                <p id="capsLockWarning">⇪ Caps Lock aktif</p>
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Login</button>
        </form>

        {{-- Link ke halaman register, buat user yang belum punya akun --}}
        <p class="text-center text-sm mt-4">Belum punya akun? <a href="{{ route('register') }}" class="text-blue-600">Daftar</a></p>
    </div>

    {{-- ============================================================
         TAMBAHAN: Script interaktivitas ekstra (tidak menyentuh atribut
         form/route/@csrf yang sudah ada, murni progressive enhancement
         di sisi client. Validasi asli tetap sepenuhnya di server).
         ============================================================ --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const emailInput   = document.getElementById('emailInput');
            const emailHint    = document.getElementById('emailHint');
            const passwordInput = document.getElementById('passwordInput');
            const toggleBtn    = document.getElementById('togglePasswordBtn');
            const capsWarning  = document.getElementById('capsLockWarning');
            const form         = document.getElementById('loginForm');
            const submitBtn    = form ? form.querySelector('button[type="submit"]') : null;

            // --- 1. Validasi format email ringan (hanya UX, bukan pengganti validasi server) ---
            function isValidEmailFormat(value) {
                return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
            }
            if (emailInput) {
                emailInput.addEventListener('input', function () {
                    const val = emailInput.value.trim();
                    if (val.length === 0) {
                        emailInput.classList.remove('field-valid', 'field-invalid');
                        emailHint.classList.remove('show');
                        return;
                    }
                    const valid = isValidEmailFormat(val);
                    emailInput.classList.toggle('field-valid', valid);
                    emailInput.classList.toggle('field-invalid', !valid);
                    emailHint.classList.toggle('show', !valid);
                });
            }

            // --- 2. Tombol show/hide password ---
            if (toggleBtn && passwordInput) {
                toggleBtn.addEventListener('click', function () {
                    const isHidden = passwordInput.type === 'password';
                    passwordInput.type = isHidden ? 'text' : 'password';
                    toggleBtn.textContent = isHidden ? '🙈' : '👁️';
                });
            }

            // --- 3. Deteksi Caps Lock aktif saat mengisi password ---
            if (passwordInput && capsWarning) {
                passwordInput.addEventListener('keyup', function (e) {
                    if (typeof e.getModifierState === 'function') {
                        const capsOn = e.getModifierState('CapsLock');
                        capsWarning.classList.toggle('show', capsOn);
                    }
                });
                passwordInput.addEventListener('blur', function () {
                    capsWarning.classList.remove('show');
                });
            }

            // --- 4. Loading state tombol submit biar user tahu proses login sedang berjalan ---
            if (form && submitBtn) {
                form.addEventListener('submit', function () {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Memproses...';
                });
            }
        });
    </script>
</body>
</html>