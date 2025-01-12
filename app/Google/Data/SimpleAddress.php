<?php

declare(strict_types=1);

namespace App\Google\Data;

use App\Data\Data;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class SimpleAddress extends Data
{
    public function __construct(
        #[MapInputName('place_id')]
        public string $placeId,
        public string $description,
    ) {}
}
