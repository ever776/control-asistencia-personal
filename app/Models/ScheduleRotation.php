<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScheduleRotation extends Model
{
    protected $fillable = [
        'schedule_id',
        'day_of_week',
        'entry_time',
        'exit_time',
    ];

    protected $casts = [
        'day_of_week' => 'integer',
        'entry_time' => 'datetime:H:i',
        'exit_time' => 'datetime:H:i',
    ];

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }
}
