<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class TrustBeneficiariesType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\TrustBeneficiaryType[]|null */
    public ?array $trustBeneficiary;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
