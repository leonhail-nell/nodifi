<?php

declare(strict_types=1);

namespace App\Data\Transformers;

use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;

class DateTransformer extends DateTimeInterfaceTransformer
{
    public const FORMAT = 'Y-m-d';

    public function __construct(
        protected ?string $format = DateTransformer::FORMAT,
        protected ?string $setTimeZone = null,
    ) {
        parent::__construct(
            format: $format,
            setTimeZone: $setTimeZone
        );
    }
}
