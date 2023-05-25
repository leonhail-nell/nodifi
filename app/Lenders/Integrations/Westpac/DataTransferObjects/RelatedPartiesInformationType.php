<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class RelatedPartiesInformationType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\RelatedPartyInformationType[]|null */
    public ?array $relatedPartyInformation;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
