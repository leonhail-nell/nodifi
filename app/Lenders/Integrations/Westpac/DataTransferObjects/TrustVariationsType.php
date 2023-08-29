<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class TrustVariationsType extends DataTransferObject
{
    /** @var \Carbon\CarbonInterface[]|null */
    public ?array $trustVariation;
}
