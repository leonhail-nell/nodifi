<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class TrustVariationsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \Carbon\CarbonInterface[]|null */
    public ?array $trustVariation;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
