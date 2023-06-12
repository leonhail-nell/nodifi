<?php

namespace App\Enums;

use App\Models\Application\Application;

enum ConnectorTypeFeature: int
{
    case CommercialSecured = 1 << 0;

    case CommercialUnsecured = 1 << 1;

    case ConsumerSecured = 1 << 2;

    case ConsumerUnsecured = 1 << 3;

    case NovatedLease = 1 << 4;

    /**
     * @throws \InvalidArgumentException
     */
    public static function fromApplication(Application $application): ?self
    {
        return match (true) {
            $application->loan->isCommercial() && $application->loan->isSecured() => static::CommercialSecured,
            $application->loan->isCommercial() && $application->loan->isUnsecured() => static::CommercialUnsecured,
            $application->loan->isConsumer() && $application->loan->isSecured() => static::ConsumerSecured,
            $application->loan->isConsumer() && $application->loan->isUnsecured() => static::ConsumerUnsecured,
            default => null
        };
    }
}
