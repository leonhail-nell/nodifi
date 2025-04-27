<?php

declare(strict_types=1);

namespace App\Quotes\Enums;

enum BrokerType: string
{
    case AssetBroker = 'Asset Broker';

    case MortgageBroker = 'Mortgage Broker';

    public function toScopeMethod(): string
    {
        return match ($this) {
            self::AssetBroker => 'assetBroker',
            self::MortgageBroker => 'mortgageBroker',
        };
    }
}
