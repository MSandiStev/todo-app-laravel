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
        'category',
        'priority',
        'is_completed',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
    ];

    // Relasi: Satu todo adalah milik satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scope: filter berdasarkan status (all/completed/pending)
    public function scopeStatus($query, $status)
    {
        if ($status === 'selesai') {
            return $query->where('is_completed', true);
        }

        if ($status === 'belum') {
            return $query->where('is_completed', false);
        }

        return $query; // 'semua' atau kosong -> tidak difilter
    }

    // Scope: filter berdasarkan kategori
    public function scopeCategory($query, $category)
    {
        if (! empty($category)) {
            return $query->where('category', $category);
        }

        return $query;
    }

    // Scope: filter berdasarkan prioritas
    public function scopePriority($query, $priority)
    {
        if (! empty($priority)) {
            return $query->where('priority', $priority);
        }

        return $query;
    }

    // Scope: search berdasarkan judul task
    public function scopeSearch($query, $keyword)
    {
        if (! empty($keyword)) {
            return $query->where('title', 'like', '%' . $keyword . '%');
        }

        return $query;
    }
}