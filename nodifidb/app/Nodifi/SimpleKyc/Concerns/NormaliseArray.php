<?php

namespace App\Nodifi\SimpleKyc\Concerns;

trait NormaliseArray
{
    /**
     * Sometimes the API returns an array of items, and sometimes it returns a
     * single item object. Normalise so that we always have a nested array.
     */
    protected function normaliseArray(array $subject, string $search): array
    {
        if (isset($subject[$search])) {
            $subject = [$subject];
        }

        return $subject;
    }
}
