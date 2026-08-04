<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Shift extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'name',
        'code',
        'start_time',
        'end_time',
        'break_duration_mins',
        'half_day_hours',
        'full_day_hours',
        'grace_period_mins',
        'overtime_min_mins',
        'allowed_late_count',
        'auto_half_day_on_late',
        'is_default',
        'status',
        'description',
        'week_offs',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'auto_half_day_on_late' => 'boolean',
        'break_duration_mins' => 'integer',
        'grace_period_mins' => 'integer',
        'overtime_min_mins' => 'integer',
        'allowed_late_count' => 'integer',
        'half_day_hours' => 'float',
        'full_day_hours' => 'float',
        'week_offs' => 'array',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty();
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public static function getDefault(): ?self
    {
        return static::where('is_default', true)->first() ?? static::first();
    }
}
