<?php

namespace App\Enums;

enum LenderFeature: int
{
    case CommercialSecured = 1 << 0;

    case CommercialUnsecured = 1 << 1;

    case ConsumerSecured = 1 << 2;

    case ConsumerUnsecured = 1 << 3;

    case NovatedLease = 1 << 4;

    case CommercialLending = 1 << 5;
}
