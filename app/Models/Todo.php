<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'category_id',
        'priority',
        'deadline',
        'is_completed',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'deadline' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getIsOverdueAttribute(): bool
    {
        if (! $this->deadline || $this->is_completed) {
            return false;
        }

        return $this->deadline->isPast();
    }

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

    public function scopeCategory($query, $categoryId)
    {
        if (! empty($categoryId)) {
            return $query->where('category_id', $categoryId);
        }

        return $query;
    }

    public function scopePriority($query, $priority)
    {
        if (! empty($priority)) {
            return $query->where('priority', $priority);
        }

        return $query;
    }

    public function scopeSearch($query, $keyword)
    {
        if (! empty($keyword)) {
            return $query->where('title', 'like', '%' . $keyword . '%');
        }

        return $query;
    }
}