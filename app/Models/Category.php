<?php

namespace App\Models; // Model ini masuk ke dalam namespace App\Models

use Illuminate\Database\Eloquent\Factories\HasFactory; // Import trait buat pakai factory (buat testing/seeding)
use Illuminate\Database\Eloquent\Model; // Import base class Model dari Eloquent (ORM Laravel)

class Category extends Model // Class Category mewarisi (extends) class Model, jadi otomatis kebagian fitur ORM (create, find, update, delete, dll)
{
    use HasFactory; // Aktifin fitur factory buat model ini (misal buat generate data dummy)

    protected $fillable = [ // Daftar kolom yang BOLEH diisi lewat mass assignment (Category::create([...]))
        'user_id', // id user pemilik kategori ini
        'name',    // nama kategori, misal "Kerja", "Kuliah"
        'color',   // warna kategori dalam format hex, misal "#ef4444"
    ];

    // Relasi: satu Category dimiliki oleh satu User (many-to-one / belongsTo)
    public function user()
    {
        return $this->belongsTo(User::class); // Category punya foreign key user_id yang mengarah ke tabel users
    }

    // Relasi: satu Category bisa punya banyak Todo (one-to-many / hasMany)
    public function todos()
    {
        return $this->hasMany(Todo::class); // Laravel otomatis cari foreign key category_id di tabel todos
    }
}