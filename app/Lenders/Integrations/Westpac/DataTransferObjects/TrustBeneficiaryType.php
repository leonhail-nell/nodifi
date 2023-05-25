<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class TrustBeneficiaryType extends DataTransferObject
{
    public string $UniqueID;

    public ?ReferencesType $references;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
