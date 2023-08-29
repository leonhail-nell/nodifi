<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class StructuredPaymentSchedulesType extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\StructuredPaymentScheduleType[]|null */
    public ?array $structuredPaymentSchedule;
}
