<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class StructuredPaymentSchedulesType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\StructuredPaymentScheduleType[]|null */
    public ?array $structuredPaymentSchedule;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
