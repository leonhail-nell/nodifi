<?php

namespace App\Nodifi\Enum\Kinds\Concerns;

trait FetchesKinds
{
    public static function fetchKinds(array $kind): array
    {
        $result = [];

        $result[$kind['id']] = $kind['name'];

        if (array_key_exists('children', $kind)) {
            foreach ($kind['children'] as $children) {
                $result = array_merge($result, static::fetchKinds($children));
            }
        }

        return $result;
    }
}
