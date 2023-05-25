<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class CardHoldersType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\CardHolderType[]|null */
    public ?array $cardHolder;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
