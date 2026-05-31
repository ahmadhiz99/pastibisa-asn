<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'category',
        'question_text',
        'options',
        'correct_answer',
        'weights',
    ];

    protected $casts = [
        'options' => 'array',
        'weights' => 'array',
    ];

    // Scopes
    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    // Hitung skor untuk opsi yang dipilih
    // TWK/TIU: benar = 5, salah = 0
    // TKP: ambil dari JSON weights
    public function getScoreForOption(?string $chosen): int
    {
        if ($chosen === null) return 0;

        if ($this->category === 'tkp') {
            return (int) ($this->weights[$chosen] ?? 0);
        }

        return $chosen === $this->correct_answer ? 5 : 0;
    }

    // Relationships
    public function exams()
    {
        return $this->belongsToMany(Exam::class, 'exam_questions')
                    ->withPivot('order');
    }

    public function userAnswers()
    {
        return $this->hasMany(UserAnswer::class);
    }
}