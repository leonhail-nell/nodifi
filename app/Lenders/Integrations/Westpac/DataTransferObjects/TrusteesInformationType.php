<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class TrusteesInformationType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\TrusteeInformationType[]|null */
    public ?array $trusteeInformation;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
