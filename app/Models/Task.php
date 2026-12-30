<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'deadline',
        'priority',
        'status',
    ];

    protected $casts = [
        'deadline' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getCategoryAttribute(): string
    {
        $text = strtolower($this->title . ' ' . ($this->description ?? ''));
        if (preg_match('/magang|intern|lamar|portofolio|linkedin|interview|\bcv\b/', $text)) {
            return 'Lamaran';
        }
        if (preg_match('/kuliah|dosen|skripsi|kelas|kuis|presentasi|makalah|ujian/', $text)) {
            return 'Kuliah';
        }
        return 'Pribadi';
    }
}