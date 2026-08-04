<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Document;
use App\Models\User;
use App\Models\Department;

class DocumentShare extends Model
{
    protected $fillable = [
        'document_id',
        'shared_with_user_id',
        'shared_with_department_id',
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'shared_with_user_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'shared_with_department_id');
    }
}
