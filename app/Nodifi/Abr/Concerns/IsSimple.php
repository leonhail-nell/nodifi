<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Concerns;

use App\Enums\YesNo;

trait IsSimple
{
    public int $score;

    public YesNo $isCurrentIndicator;

    public static function prepareForPipeline(array $properties): array
    {
        $properties['isCurrentIndicator'] = $properties['isCurrentIndicator'] === 'Y' ? YesNo::Yes : YesNo::No;

        return $properties;
    }
}
