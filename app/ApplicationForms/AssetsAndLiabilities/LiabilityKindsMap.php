<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities;

use App\Nodifi\Enum\Kinds;

class LiabilityKindsMap
{
    public static function vehicles(): array
    {
        return [
            Kinds\Liability::carLoan(),
            Kinds\Liability::novatedLease(),
            Kinds\Liability::otherAssetLoan(),
        ];
    }

    public static function property(): array
    {
        return [
            Kinds\Liability::lineOfCreditSecured(),
            Kinds\Liability::mortgageInvestment(),
            Kinds\Liability::mortgageOwnerOccupied(),
        ];
    }

    public static function cardsAndCredit(): array
    {
        return [
            Kinds\Liability::cardsCredit(),
            Kinds\Liability::creditCard(),
            Kinds\Liability::fuelCard(),
            Kinds\Liability::lineOfCreditUnsecured(),
            Kinds\Liability::overdraft(),
            Kinds\Liability::storeCard(),
            Kinds\Liability::buyNowPayLater(),
        ];
    }

    public static function otherLoans(): array
    {
        return [
            Kinds\Liability::loanOther(),
            Kinds\Liability::interestFreeNonCard(),
            Kinds\Liability::loanAsGuarantor(),
            Kinds\Liability::otherLoan(),
            Kinds\Liability::payDayLoan(),
            Kinds\Liability::unsecuredPersonalLoan(),
        ];
    }

    public static function otherLiabilities(): array
    {
        return [
            Kinds\Liability::otherLiability(),
            Kinds\Liability::HECSHELP(),
            Kinds\Liability::outstandingTaxation(),
        ];
    }
}
