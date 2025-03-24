<?php

declare(strict_types=1);

namespace App\MyCRM\Enums;

enum AddressType: string
{
    case CurrentAddress = 'CurrentAddress';

    case Other = 'Other';

    case PostSettlementAddress = 'PostSettlementAddress';

    case PostalAddress = 'PostalAddress';

    case PreviousAddress = 'PreviousAddress';
}
