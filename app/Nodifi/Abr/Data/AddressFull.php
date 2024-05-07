<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Data;

use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class AddressFull extends Address
{
    public ?string $addressLine1;

    public ?string $addressLine2;

    public ?string $suburb;

    public ?string $countryName;
}
