<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\RateComposition\BaseRate;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RateComposition extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?float $customerRiskMargin;

    public ?float $introductoryMargin;

    public ?float $originatorMargin;

    public ?float $paymentTypeMargin;

    public ?string $pricingConstruct;

    public ?float $productMargin;

    public ?float $termPremium;

    public ?float $totalInterestRate;

    public ?BaseRate $baseRate;
}
