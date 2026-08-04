<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\User;
use App\Models\DocumentVersion;
use App\Models\DocumentShare;
use App\Models\DocumentLog;

class Document extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'parent_id',
        'is_folder',
        'name',
        'path',
        'size',
        'mime_type',
        'version',
        'tag',
        'user_id',
        'is_restricted',
        'expires_at',
    ];

    protected $casts = [
        'is_folder' => 'boolean',
        'is_restricted' => 'boolean',
        'expires_at' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Document::class, 'parent_id');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(DocumentVersion::class);
    }

    public function shares(): HasMany
    {
        return $this->hasMany(DocumentShare::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(DocumentLog::class);
    }
}
