<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Data\Simple;

use App\Enums\YesNo;
use App\Nodifi\Abr\Data\Address as BaseAddress;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class Address extends BaseAddress
{
    public YesNo $isCurrentIndicator;

    public static function prepareForPipeline(array $properties): array
    {
        $properties['isCurrentIndicator'] = $properties['isCurrentIndicator'] === 'Y' ? YesNo::Yes : YesNo::No;

        return $properties;
    }
}
