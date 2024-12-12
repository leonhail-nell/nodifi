<?php

declare(strict_types=1);

namespace App\Enums;

use ArchTech\Enums\Options;

enum BrokerType: string
{
    use Options;

    case MortgageBroker = 'Mortgage Broker';

    case FinanceBroker = 'Finance Broker';

    case CarDealer = 'Car Dealer';

    case Other = 'Other';

    private const array FINANCE_BROKER_PLAN_CODES = ['SPCP.001', 'SPCB.001', 'FSST.001'];

    public static function fromMyCrmServicePlanCode(string $servicePlanCode): self
    {
        return in_array($servicePlanCode, self::FINANCE_BROKER_PLAN_CODES, true)
            ? self::FinanceBroker
            : self::MortgageBroker;
    }
}
