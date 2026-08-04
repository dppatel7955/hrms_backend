<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class SalaryStructure extends Model
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty();
    }

    protected $fillable = [
        'user_id',
        'basic',
        'hra',
        'special_allowance',
        'ot_hours',
        'ot_amount',
        'gross_salary',
        'pf',
        'pt',
        'esi',
        'tds',
        'lwf',
        'late_deduction',
        'total_deduction',
        'net_salary',
        'salary_month',
        'present_days',
        'leave_days',
        'weekoffs_count',
        'paid_holidays_count',
        'paid_days',
    ];

    protected function casts(): array
    {
        return [
            'salary_month' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
