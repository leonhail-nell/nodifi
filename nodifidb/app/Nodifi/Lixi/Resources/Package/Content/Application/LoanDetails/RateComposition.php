<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\RateComposition\BaseRate;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RateComposition extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?BaseRate $baseRate;

    public ?YesNo $disclosedToCustomer;

    public ?float $customerRiskMargin;

    public ?float $introducerMargin;

    public ?float $introductoryMargin;

    public ?float $netCustomerRiskMargin;

    public ?float $originatorMargin;

    public ?float $paymentTypeMargin;

    public ?float $productMargin;

    public ?float $subsidyBaseAmount;

    public ?float $subsidyBasePercent;

    public ?float $subsidyRateSacrifice;

    public ?float $termPremium;

    public ?float $totalInterestRate;

    public ?string $pricingConstruct;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'disclosedToCustomer' => YesNo::tryFrom(data_get($parameters, 'disclosedToCustomer')),
        ]));
    }
}
