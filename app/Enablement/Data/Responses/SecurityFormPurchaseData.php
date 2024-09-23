<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Values\Condition;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class SecurityFormPurchaseData extends Data
{
    public function __construct(
        public ?Condition $condition,
        public string $nvic,
        public ?string $yearOfManufacture,
        public string $make,
        public string $model,
        public string $variant,
    ) {}

    public static function fromPurchase(Purchase $purchase): static
    {
        return new self(
            condition: Condition::tryFromNull($purchase->condition),
            nvic: $purchase->nvic ?: '',
            yearOfManufacture: (string) $purchase->year_of_manufacture,
            make: $purchase->make ?: '',
            model: $purchase->model ?: '',
            variant: $purchase->variant ?: '',
        );
    }
}
