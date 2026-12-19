<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Todo extends Model
{
    public const PRIORITIES = [
        'low' => '低',
        'medium' => '中（通常）',
        'high' => '高',
    ];

    public const CATEGORIES = [
        'work' => '仕事',
        'study' => '学習',
        'personal' => '個人',
    ];

    protected $fillable = [
        'task',
        'is_completed',
        'due_date',
        'priority',
        'category',
    ];

    protected function casts(): array
    {
        return [
            'is_completed' => 'boolean',
            'due_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
