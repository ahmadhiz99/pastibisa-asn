<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExamResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id', 'user_id',
        'twk_score', 'tiu_score', 'tkp_score', 'total_score',
        'correct_count', 'wrong_count', 'empty_count',
    ];

    protected $casts = [
        'twk_score'     => 'integer',
        'tiu_score'     => 'integer',
        'tkp_score'     => 'integer',
        'total_score'   => 'integer',
        'correct_count' => 'integer',
        'wrong_count'   => 'integer',
        'empty_count'   => 'integer',
    ];

    public function examSession()
    {
        return $this->belongsTo(ExamSession::class, 'session_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}