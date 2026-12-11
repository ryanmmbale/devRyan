<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Key-value copy for the parts of the site that are singular rather than a
 * list — the hero, the about tiles, contact details. Everything is stored
 * JSON-encoded, so a key can hold a string, a list of tools, or the socials.
 */
class Setting extends Model
{
    public $incrementing = false;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    /**
     * @var list<string>
     */
    protected $fillable = ['key', 'value'];

    private const CACHE_KEY = 'settings.map';

    /**
     * Reads happen on every public page render, writes almost never.
     */
    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'value' => 'json',
        ];
    }

    /**
     * Every setting, keyed. Cached until something is written.
     *
     * @return Collection<string, mixed>
     */
    public static function map(): Collection
    {
        return collect(Cache::rememberForever(
            self::CACHE_KEY,
            fn (): array => static::query()->pluck('value', 'key')->all(),
        ));
    }

    public static function value(string $key, mixed $default = null): mixed
    {
        return static::map()->get($key, $default);
    }

    /**
     * @return list<mixed>
     */
    public static function list(string $key): array
    {
        $value = static::value($key, []);

        return is_array($value) ? array_values($value) : [];
    }

    public static function put(string $key, mixed $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /**
     * @param  array<string, mixed>  $values
     */
    public static function putMany(array $values): void
    {
        foreach ($values as $key => $value) {
            static::put($key, $value);
        }
    }
}
