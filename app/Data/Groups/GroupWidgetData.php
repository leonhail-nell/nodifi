<?php

declare(strict_types=1);

namespace App\Data\Groups;

use App\Enums\Widget\Target;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class GroupWidgetData extends Data
{
    public function __construct(
        public ?int $originationFee,
        public ?float $customerDiscountRate,
        public Target $target,
    ) {
    }

    public static function fromArray(array $parameters): GroupWidgetData
    {
        return new self(
            $parameters['originationFee'] ?? null,
            $parameters['customerDiscountRate'] ?? null,
            Target::fromValue($parameters['target'] ?? ''),
        );
    }
}
