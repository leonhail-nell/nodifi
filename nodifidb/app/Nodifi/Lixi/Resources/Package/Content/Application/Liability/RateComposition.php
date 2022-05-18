<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\RateComposition\BaseRate;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RateComposition extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $customerRiskMargin;

    /** @var float|int|null */
    public $introductoryMargin;

    /** @var float|int|null */
    public $netCustomerRiskMargin;

    /** @var float|int|null */
    public $paymentTypeMargin;

    /** @var float|int|null */
    public $productMargin;

    /** @var float|int|null */
    public $termPremium;

    /** @var float|int|null */
    public $totalInterestRate;

    public ?BaseRate $baseRate;

    public ?YesNo $disclosedToCustomer;

    public ?string $pricingConstruct;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'disclosedToCustomer' => YesNo::tryFrom(data_get($parameters, 'disclosedToCustomer')),
        ]));
    }
}
