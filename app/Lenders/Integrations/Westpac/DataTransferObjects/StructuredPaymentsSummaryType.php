<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class StructuredPaymentsSummaryType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\PaymentSummaryType[]|null */
    public ?array $structurePaymentSummary;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
