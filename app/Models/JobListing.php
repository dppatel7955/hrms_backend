<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class JobListing extends Model
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty();
    }

    protected $fillable = [
        'title',
        'description',
        'department_id',
        'designation_id',
        'location',
        'employment_type',
        'vacancy_count',
        'last_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'last_date' => 'date',
        ];
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function designation()
    {
        return $this->belongsTo(Designation::class);
    }

    public function applicants()
    {
        return $this->hasMany(Applicant::class);
    }
}
