<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Data;

use App\Enums\YesNo;
use App\Nodifi\Abr\Casts\AbrDateCast;
use Carbon\CarbonInterface;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class Identifier extends Data
{
    public ?string $identifierValue;

    public ?YesNo $isCurrentIndicator;

    public ?string $replacedIdentifierValue;

    #[WithCast(AbrDateCast::class)]
    public ?CarbonInterface $replacedFrom;

    public static function prepareForPipeline(array $properties): array
    {
        $properties['isCurrentIndicator'] = ($properties['isCurrentIndicator'] === 'Y') ? YesNo::Yes : YesNo::No;

        return $properties;
    }
}
