<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class StructuredPaymentFeesType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\StructuredPaymentFeeType[]|null */
    public ?array $structuredPaymentFee;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
