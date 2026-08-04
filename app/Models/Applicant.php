<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Applicant extends Model
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty();
    }

    protected $fillable = [
        'job_listing_id',
        'name',
        'email',
        'phone',
        'resume_path',
        'current_stage',
        'converted_user_id',
        'applied_date',
    ];

    protected function casts(): array
    {
        return [
            'applied_date' => 'date',
        ];
    }

    public function jobListing()
    {
        return $this->belongsTo(JobListing::class);
    }
}
