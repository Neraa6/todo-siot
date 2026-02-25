<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    protected $fillable = [
        'board_id',
        'title',
        'description',
        'status',
        'deadline',
        'assigned_to',
        'is_completed',
    ];

    protected $casts = [
        'deadline' => 'date',
        'is_completed' => 'boolean',
    ];

    public function board(): BelongsTo
    {
        return $this->belongsTo(Board::class);
    }

    // Helper untuk status label
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'todo' => 'To Do',
            'in-progress' => 'In Progress',
            'done' => 'Done',
        };
    }
}