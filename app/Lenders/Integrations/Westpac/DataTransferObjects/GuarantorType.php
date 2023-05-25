<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class GuarantorType extends DataTransferObject
{
    public string $UniqueID;

    public ?AdditionalSecuritiesType $additionalSecurities;

    public ?ASType $additionalSecurity;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
