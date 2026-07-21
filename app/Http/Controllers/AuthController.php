<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;      // Facade untuk mengelola autentikasi (login, logout, cek user aktif)
use Illuminate\Support\Facades\Hash;      // Facade untuk enkripsi password (hashing)
use Illuminate\Support\Facades\Validator; // Facade untuk validasi input secara manual
use App\Models\User;                      // Model User, representasi tabel 'users' di database

class AuthController extends Controller
{
    /**
     * Menampilkan halaman form register.
     * Method ini hanya mengembalikan view, tidak ada proses data.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Memproses data yang dikirim dari form register.
     */
    public function register(Request $request)
    {
        // 1. VALIDASI INPUT
        // Mengecek apakah data yang dikirim user sudah sesuai aturan
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',                 // Nama wajib diisi, teks, maksimal 255 karakter
            'email' => 'required|string|email|max:255|unique:users', // Email wajib, format email valid, dan belum terdaftar di tabel users
            'password' => 'required|string|min:6|confirmed',     // Password wajib, minimal 6 karakter, harus sama dengan field 'password_confirmation'
        ]);

        // 2. CEK JIKA VALIDASI GAGAL
        // Kalau ada input yang tidak sesuai aturan, user dikembalikan ke form
        // withErrors() -> mengirim pesan error ke view
        // withInput()  -> mengembalikan input yang sudah diisi (kecuali password) biar user tidak perlu ngetik ulang
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // 3. SIMPAN DATA USER BARU
        // Password di-hash dulu (dienkripsi) sebelum disimpan ke database, tidak pernah simpan password asli/plain text
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // 4. LANGSUNG LOGIN-KAN USER SETELAH BERHASIL REGISTER
        // Supaya user tidak perlu login manual lagi setelah daftar akun
        Auth::login($user);

        // 5. REDIRECT KE DASHBOARD
        // dengan pesan sukses yang bisa ditampilkan di halaman dashboard (session flash message)
        return redirect()->route('dashboard')->with('success', 'Registrasi berhasil!');
    }

    /**
     * Menampilkan halaman form login.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Memproses data yang dikirim dari form login.
     */
    public function login(Request $request)
    {
        // 1. VALIDASI SEKALIGUS AMBIL DATA
        // $request->validate() akan otomatis melempar error ke halaman sebelumnya jika gagal
        // (beda dengan Validator::make yang manual, ini versi singkatnya)
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. COBA LOGIN-KAN USER
        // Auth::attempt() otomatis mengecek: apakah email terdaftar, dan apakah password (setelah di-hash) cocok
        if (Auth::attempt($credentials)) {

            // 3. REGENERATE SESSION ID
            // Mencegah serangan session fixation (keamanan), setiap login sukses session ID diperbarui
            $request->session()->regenerate();

            // 4. REDIRECT KE HALAMAN TUJUAN
            // intended() akan mengarahkan user ke halaman yang tadinya mau diakses sebelum diminta login
            // kalau tidak ada, fallback ke halaman dashboard
            return redirect()->intended(route('dashboard'));
        }

        // 5. JIKA LOGIN GAGAL (email/password salah)
        // Kembali ke halaman login dengan pesan error,
        // onlyInput('email') -> hanya email yang dikembalikan ke form, password dikosongkan lagi (alasan keamanan)
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    /**
     * Proses logout user.
     */
    public function logout(Request $request)
    {
        // 1. LOGOUT USER
        // Menghapus data autentikasi user dari session
        Auth::logout();

        // 2. INVALIDATE SESSION
        // Menghapus seluruh data session yang aktif, mencegah session lama dipakai ulang
        $request->session()->invalidate();

        // 3. REGENERATE CSRF TOKEN
        // Membuat token keamanan (CSRF) baru, supaya token lama tidak bisa dipakai untuk request palsu
        $request->session()->regenerateToken();

        // 4. REDIRECT KE HALAMAN LOGIN
        return redirect()->route('login');
    }
}