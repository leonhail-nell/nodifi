<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class StructuredPaymentsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\StructuredPaymentType[]|null */
    public ?array $structuredPayment;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
