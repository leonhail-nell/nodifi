<?php

namespace App\Enums;

use App\Models\Application\Application;

enum LenderFeature: int
{
    case CommercialSecured = 1 << 0;

    case CommercialUnsecured = 1 << 1;

    case ConsumerSecured = 1 << 2;

    case ConsumerUnsecured = 1 << 3;

    case NovatedLease = 1 << 4;

    case CommercialLending = 1 << 5;

    public static function fromApplication(Application $application): ?self
    {
        return match ([true, true]) {
            [$application->type?->isCommercialLending(), true] => self::CommercialLending,
            [$application->isCommercial(), $application->loan?->isSecured()] => self::CommercialSecured,
            [$application->isCommercial(), $application->loan?->isUnsecured()] => self::CommercialUnsecured,
            [$application->isConsumer(), $application->loan?->isSecured()] => self::ConsumerSecured,
            [$application->isConsumer(), $application->loan?->isUnsecured()] => self::ConsumerUnsecured,
            default => null,
        };
    }
}
