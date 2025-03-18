<?php

declare(strict_types=1);

namespace App\MyCRM\Enums;

enum AddressType: string
{
    case CurrentAddress = 'CurrentAddress';

    case PostalAddress = 'PostalAddress';

    case PostSettlementAddress = 'PostSettlementAddress';

    case PreviousAddress = 'PreviousAddress';

    case Other = 'Other';
}
