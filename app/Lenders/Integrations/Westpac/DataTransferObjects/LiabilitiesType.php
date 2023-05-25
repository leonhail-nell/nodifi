<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class LiabilitiesType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\LiabilityType[]|null */
    public ?array $liability;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
