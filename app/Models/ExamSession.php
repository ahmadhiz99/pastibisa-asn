<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExamSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'exam_id', 'session_type',
        'started_at', 'ended_at', 'custom_settings',
    ];

    protected $casts = [
        'started_at'      => 'datetime',
        'ended_at'        => 'datetime',
        'custom_settings' => 'array',
    ];

    // Ambil durasi menit sesuai tipe sesi
    public function getDurationMinutes(): ?int
    {
        if ($this->session_type === 'tryout') {
            return optional($this->exam)->duration_minutes;
        }
        return $this->custom_settings['duration_minutes'] ?? null;
    }

    // Hitung sisa waktu dalam detik (server-side)
    // Rumus: (started_at + duration × 60) − now()
    public function getRemainingSeconds(): ?int
    {
        $duration = $this->getDurationMinutes();
        if ($duration === null) return null; // mode santai

        $deadline = $this->started_at->addMinutes($duration);
        return max(0, now()->diffInSeconds($deadline, false));
    }

    public function isTimeUp(): bool
    {
        $remaining = $this->getRemainingSeconds();
        if ($remaining === null) return false;
        return $remaining <= 0;
    }

    public function isActive(): bool
    {
        return $this->ended_at === null;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->whereNull('ended_at');
    }

    public function scopeCompleted($query)
    {
        return $query->whereNotNull('ended_at');
    }

    // Ambil soal sesuai tipe sesi
    public function getQuestions()
    {
        if ($this->session_type === 'tryout') {
            return $this->exam->questions;
        }

        $ids = $this->custom_settings['question_ids'] ?? [];
        return Question::whereIn('id', $ids)
                       ->orderByRaw('FIELD(id, ' . implode(',', $ids) . ')')
                       ->get();
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function userAnswers()
    {
        return $this->hasMany(UserAnswer::class, 'session_id');
    }

    public function examResult()
    {
        return $this->hasOne(ExamResult::class, 'session_id');
    }
}