<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    protected $fillable = [
        'name',
        'entry_time',
        'exit_time',
        'type',
        'is_active',
    ];

    protected $casts = [
        'entry_time' => 'datetime:H:i',
        'exit_time' => 'datetime:H:i',
        'is_active' => 'boolean',
    ];

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }

    public function rotations(): HasMany
    {
        return $this->hasMany(ScheduleRotation::class);
    }
}
