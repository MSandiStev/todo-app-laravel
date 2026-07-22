<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Atribut Fillable (PHP 8 Attribute): Menentukan kolom yang boleh diisi secara Mass Assignment
#[Fillable(['name', 'email', 'password'])]

// Atribut Hidden (PHP 8 Attribute): Menyembunyikan kolom sensitif agar tidak muncul saat data di-convert ke Array / JSON
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    // Traits yang dipakai: HasFactory (buat seeder/testing) dan Notifiable (buat kirim notifikasi)
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    // Konversi tipe data otomatis (Data Casting) untuk atribut di Model User
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime', // Mengubah email_verified_at jadi tipe Carbon/Datetime
            'password' => 'hashed',            // Otomatis meng-hash password saat disimpan/di-update
        ];
    }

    // RELASI ELOQUENT

    // Relasi One-to-Many: 1 User bisa memiliki banyak Tugas (Todo)
    public function todos()
    {
        return $this->hasMany(Todo::class);
    }
}