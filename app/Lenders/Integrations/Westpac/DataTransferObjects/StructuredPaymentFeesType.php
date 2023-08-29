<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class StructuredPaymentFeesType extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\StructuredPaymentFeeType[]|null */
    public ?array $structuredPaymentFee;
}
