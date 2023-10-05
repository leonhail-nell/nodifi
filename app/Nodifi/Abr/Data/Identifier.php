<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Data;

use App\Enums\YesNo;
use App\Nodifi\Abr\Casts\AbrDateCast;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Data;

class Identifier extends Data
{
    public ?string $identifierValue;

    public ?YesNo $isCurrentIndicator;

    public ?string $replacedIdentifierValue;

    #[WithCast(AbrDateCast::class)]
    public ?CarbonInterface $replacedFrom;

    public static function prepareForPipeline(Collection $properties): Collection
    {
        $properties->put('isCurrentIndicator', $properties->get('isCurrentIndicator') === 'Y' ? YesNo::Yes : YesNo::No);

        return $properties;
    }
}
