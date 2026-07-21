<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    use HasFactory;

    // Kolom yang diizinkan buat diisi data
    protected $fillable = [
        'user_id',
        'title',
        'is_completed',
    ];

    // Relasi: Satu todo adalah milik satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}