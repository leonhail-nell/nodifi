<?php

declare(strict_types=1);

namespace App\Nodifi;

use App\Models\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

final class ModelStore
{
    protected static array $map = [];

    private function __construct()
    {
        // Do not instantiate this object.
    }

    public static function forget(Model $model): void
    {
        Arr::forget(self::$map, self::keyForModel($model));
    }

    public static function get(Model $model): ?string
    {
        return Arr::get(self::$map, self::keyForModel($model));
    }

    public static function keyForModel(Model $model): string
    {
        return sprintf('%s:%s', $model::class, $model->id);
    }

    public static function map(): array
    {
        return self::$map;
    }

    public static function purge(): void
    {
        self::$map = [];
    }

    public static function remember(Model $model): string
    {
        $key = self::keyForModel($model);

        self::$map = Arr::add(self::$map, $key, Str::ulid()->toBase58());

        return Arr::get(self::$map, $key);
    }
}
