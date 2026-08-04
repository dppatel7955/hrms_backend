<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Setting extends Model
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty();
    }

    protected $fillable = ['key', 'value'];

    public static function allCached(): Collection
    {
        return Cache::remember('settings.all', 3600, function () {
            return self::query()->pluck('value', 'key');
        });
    }

    public static function getValue($key, $default = null)
    {
        $all = static::allCached();

        return $all[$key] ?? $default;
    }

    public static function setValue($key, $value)
    {
        self::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget("setting.{$key}");
        Cache::forget('settings.all');
        Cache::forget('settings.boot');
    }

    public static function forgetCache(?string $key = null): void
    {
        if ($key) {
            Cache::forget("setting.{$key}");
        }

        Cache::forget('settings.all');
        Cache::forget('settings.boot');
    }
}
