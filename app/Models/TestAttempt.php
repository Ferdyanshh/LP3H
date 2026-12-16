<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TestAttempt extends Model
{
    protected $fillable = [
        'user_id',
        'jenis',
        'attempt_number',
        'score',
        'max_score',
        'answers',
        'question_order',
    ];

    protected function casts(): array
    {
        return [
            'answers' => 'array',
            'question_order' => 'array',
            'attempt_number' => 'integer',
            'score' => 'integer',
            'max_score' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
