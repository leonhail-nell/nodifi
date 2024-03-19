<?php

declare(strict_types=1);

namespace App\Embr\Data;

use App\Data\Data;

final class PurchaseData extends Data
{
    public function __construct(
        public ?string $make,
        public ?string $model,
        public ?string $variant,
    ) {
    }
}
