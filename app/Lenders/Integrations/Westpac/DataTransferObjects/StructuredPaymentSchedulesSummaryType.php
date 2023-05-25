<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class StructuredPaymentSchedulesSummaryType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\StructuredPaymentScheduleSummaryType[]|null */
    public ?array $structuredPaymentScheduleSummary;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
