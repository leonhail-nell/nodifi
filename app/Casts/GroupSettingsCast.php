<?php

declare(strict_types=1);

namespace App\Casts;

use App\Data\Groups\GroupSettingsData;
use App\Traits\PatchesJsonAttribute;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

class GroupSettingsCast implements CastsAttributes
{
    use PatchesJsonAttribute;

    /**
     * Cast the given value.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function get(Model $model, string $key, mixed $value, array $attributes)
    {
        if (! is_null($value)) {
            $value = json_decode($value, true);
        }

        return GroupSettingsData::fromArray($value ?: []);
    }

    /**
     * Prepare the given value for storage.
     *
     * @param  array<string, mixed>  $attributes
     * @return array<string, string>
     */
    public function set(Model $model, string $key, mixed $value, array $attributes)
    {
        if (is_null($value)) {
            return null;
        }

        if ($value instanceof GroupSettingsData) {
            $value = $value->toArray();
        }

        return json_encode($value);
    }
}
