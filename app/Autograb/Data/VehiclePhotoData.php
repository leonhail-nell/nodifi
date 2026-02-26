<?php

declare(strict_types=1);

namespace App\Autograb\Data;

use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class VehiclePhotoData extends Data
{
    public function __construct(
        public ?string $url,
    ) {}
}
