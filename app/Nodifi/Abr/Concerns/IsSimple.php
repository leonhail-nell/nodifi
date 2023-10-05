<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Concerns;

use App\Enums\YesNo;
use Illuminate\Support\Collection;

trait IsSimple
{
    public int $score;

    public YesNo $isCurrentIndicator;

    public static function prepareForPipeline(Collection $properties): Collection
    {
        $properties->put('isCurrentIndicator', $properties->get('isCurrentIndicator') === 'Y' ? YesNo::Yes : YesNo::No);

        return $properties;
    }
}
