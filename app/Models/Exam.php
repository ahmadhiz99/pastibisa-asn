<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'duration_minutes', 'is_active'];

    protected $casts = [
        'is_active'        => 'boolean',
        'duration_minutes' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function questions()
    {
        return $this->belongsToMany(Question::class, 'exam_questions')
                    ->withPivot('order')
                    ->orderByPivot('order');
    }

    public function examSessions()
    {
        return $this->hasMany(ExamSession::class);
    }
}