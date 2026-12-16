<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TestResult extends Model
{
    protected $table = 'test_results';

    protected $fillable = [
        'user_id',
        'pre_test_score',
        'post_test_score',
        'pre_test_extra_attempts',
        'post_test_extra_attempts',
        'progress',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'pre_test_extra_attempts' => 'integer',
            'post_test_extra_attempts' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(TestAttempt::class, 'user_id', 'user_id');
    }
}
