<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\LeaveType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, HasRoles, LogsActivity, Notifiable, SoftDeletes;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontLogIfAttributesChangedOnly(['password', 'remember_token']);
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'status',
        'phone',
        'city',
        'state',
        'country',
        'address',
        'avatar',
        'last_login_at',
        'employee_code',
        'department_id',
        'designation_id',
        'dob',
        'gender',
        'marital_status',
        'alternate_phone',
        'joining_date',
        'employment_type',
        'salary',
        'bank_name',
        'bank_account_number',
        'bank_ifsc',
        'pan_number',
        'uan_number',
        'esi_number',
        'payroll_settings',
        'shift_id',
        'manager_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at' => 'datetime',
            'dob' => 'date',
            'joining_date' => 'date',
            'salary' => 'decimal:2',
            'payroll_settings' => 'array',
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

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function subordinates()
    {
        return $this->hasMany(User::class, 'manager_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function leaveBalances()
    {
        return $this->hasMany(LeaveBalance::class);
    }

    public function salaryStructures()
    {
        return $this->hasMany(SalaryStructure::class);
    }

    public function assetAssignments()
    {
        return $this->hasMany(AssetAssignment::class);
    }

    public function overtimeRequests()
    {
        return $this->hasMany(OvertimeRequest::class);
    }

    public static function generateNextEmployeeCode(): string
    {
        $maxSuffix = 0;
        $codes = self::where('employee_code', 'like', 'EMP-%')->pluck('employee_code');
        foreach ($codes as $code) {
            $num = (int) str_replace('EMP-', '', $code);
            if ($num > $maxSuffix) {
                $maxSuffix = $num;
            }
        }
        $nextId = $maxSuffix + 1;
        return 'EMP-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);
    }

    protected static function booted()
    {
        static::creating(function ($user) {
            if (empty($user->employee_code)) {
                $user->employee_code = self::generateNextEmployeeCode();
            }
        });
        static::created(function ($user) {
            if ($user->employee_code) {
                $user->initializeLeaveBalances();

                // Automatically create personal folder for user based on Employee Code
                \App\Models\Document::firstOrCreate([
                    'parent_id' => null,
                    'is_folder' => true,
                    'name' => $user->employee_code,
                    'user_id' => $user->id,
                ]);
            }
        });

        static::updated(function ($user) {
            if ($user->wasChanged('employee_code') && $user->employee_code) {
                if ($user->leaveBalances()->where('year', date('Y'))->count() === 0) {
                    $user->initializeLeaveBalances();
                }

                // Automatically create personal folder for user based on Employee Code
                \App\Models\Document::firstOrCreate([
                    'parent_id' => null,
                    'is_folder' => true,
                    'name' => $user->employee_code,
                    'user_id' => $user->id,
                ]);
            }
        });
    }

    public function initializeLeaveBalances(?int $year = null)
    {
        $this->initializeLeaveBalancesForYear($year ?? (int) date('Y'));
    }

    public function initializeLeaveBalancesForYear(int $year): void
    {
        $leaveTypes = LeaveType::all();
        foreach ($leaveTypes as $type) {
            $this->leaveBalances()->firstOrCreate(
                ['leave_type_id' => $type->id, 'year' => $year],
                ['balance' => $type->max_per_year]
            );
        }
    }

    public function sendEmailVerificationNotification()
    {
        try {
            $this->notify(new \Illuminate\Auth\Notifications\VerifyEmail);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Verification email failed: ' . $e->getMessage());
            session()->flash('warning', 'Verification email could not be sent. Please check your SMTP settings.');
        }
    }
}
