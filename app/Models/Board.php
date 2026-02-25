<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Board extends Model
{
    protected $fillable = [
        'title',
        'description',
    ];

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    // Helper untuk progress
    public function getProgressAttribute(): array
    {
        $total = $this->tasks->count();
        $done = $this->tasks->where('status', 'done')->count();
        $inProgress = $this->tasks->where('status', 'in-progress')->count();
        $todo = $total - $done - $inProgress;
        $pctDone = $total === 0 ? 0 : round(($done / $total) * 100);

        return [
            'total' => $total,
            'done' => $done,
            'in_progress' => $inProgress,
            'todo' => $todo,
            'percentage' => $pctDone,
        ];
    }
}