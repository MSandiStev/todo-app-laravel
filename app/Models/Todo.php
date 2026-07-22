<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    use HasFactory;

    // Kolom-kolom yang diizinkan untuk diisi secara Mass Assignment
    protected $fillable = [
        'user_id',     // ID user pemilik tugas
        'title',       // Judul / nama tugas
        'category_id', // ID kategori tugas
        'priority',    // Tingkat prioritas (Low/Medium/High)
        'deadline',    // Tenggat waktu pengerjaan
        'is_completed',// Status tugas (selesai/belum)
    ];

    // Konversi tipe data otomatis (Data Casting) saat diambil dari database
    protected $casts = [
        'is_completed' => 'boolean',  // Diubah jadi tipe data true/false
        'deadline' => 'datetime',     // Diubah jadi format objek Carbon/Datetime
    ];

    // RELASI ELOQUENT

    // Relasi ke Model User: 1 Tugas dimiliki oleh 1 User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Model Category: 1 Tugas terikat pada 1 Kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // ACCESSOR (Virtual Attribute)

    // Accessor untuk ngecek apakah tugas udah lewatin deadline atau belum ($todo->is_overdue)
    public function getIsOverdueAttribute(): bool
    {
        // Kalo gak ada deadline ATAU tugasnya udah selesai, return false (gak terhitung telat)
        if (! $this->deadline || $this->is_completed) {
            return false;
        }

        // Ngecek apakah tanggal deadline udah lewat dibanding waktu sekarang
        return $this->deadline->isPast();
    }

    // LOCAL QUERY SCOPES (Fungsi untuk Filter Data)

    // Scope buat filter tugas berdasarkan status ('selesai' atau 'belum')
    public function scopeStatus($query, $status)
    {
        if ($status === 'selesai') {
            return $query->where('is_completed', true);
        }

        if ($status === 'belum') {
            return $query->where('is_completed', false);
        }

        return $query;
    }

    // Scope buat filter tugas berdasarkan ID Kategori
    public function scopeCategory($query, $categoryId)
    {
        if (! empty($categoryId)) {
            return $query->where('category_id', $categoryId);
        }

        return $query;
    }

    // Scope buat filter tugas berdasarkan Prioritas (Low, Medium, High)
    public function scopePriority($query, $priority)
    {
        if (! empty($priority)) {
            return $query->where('priority', $priority);
        }

        return $query;
    }

    // Scope buat pencarian tugas berdasarkan kata kunci (keyword) pada judul
    public function scopeSearch($query, $keyword)
    {
        if (! empty($keyword)) {
            return $query->where('title', 'like', '%' . $keyword . '%');
        }

        return $query;
    }
}