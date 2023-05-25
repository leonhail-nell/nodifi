<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class PartnershipsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\PartnershipType[]|null */
    public ?array $partnership;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
