<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class LeaveType extends Model
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty();
    }

    //
    protected $fillable = [
        'name',
        'max_per_year',
        'carry_forward',
    ];

    protected $casts = [
        'carry_forward' => 'boolean',
    ];
}
