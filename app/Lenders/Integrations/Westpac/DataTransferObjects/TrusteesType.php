<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class TrusteesType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\TrusteeType[]|null */
    public ?array $trustee;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
