<?php

namespace App\Enums;

enum LoanType: int
{
    case CommercialSecured = 1;

    case CommercialUnsecured = 2;

    case ConsumerSecured = 4;

    case ConsumerUnsecured = 8;

    case NovatedLease = 16;
}
