<?php

namespace App\Models; 

use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model; 

class Category extends Model // Class Category mewarisi (extends) class Model
{
    use HasFactory; 

    protected $fillable = [ // Daftar kolom yang BOLEH diisi lewat mass assignment (Category::create([...]))
        'user_id', // id user pemilik kategori ini
        'name',    // nama kategori
        'color',   // warna kategori dalam format hex
    ];

    // Relasi: satu Category dimiliki oleh satu User (many-to-one / belongsTo)
    public function user()
    {
        return $this->belongsTo(User::class); // Category punya foreign key user_id yang mengarah ke tabel users
    }

    // Relasi: satu Category bisa punya banyak Todo (one-to-many / hasMany)
    public function todos()
    {
        return $this->hasMany(Todo::class); // Laravel otomatis cari foreign key category_id di tabel todo
    }
}