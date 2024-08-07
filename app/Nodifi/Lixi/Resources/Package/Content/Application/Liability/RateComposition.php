<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\RateComposition\BaseRate;

class RateComposition extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?BaseRate $baseRate;

    /** @var float|int|null */
    public $customerRiskMargin;

    public ?YesNo $disclosedToCustomer;

    /** @var float|int|null */
    public $introductoryMargin;

    /** @var float|int|null */
    public $netCustomerRiskMargin;

    /** @var float|int|null */
    public $paymentTypeMargin;

    public ?string $pricingConstruct;

    /** @var float|int|null */
    public $productMargin;

    /** @var float|int|null */
    public $termPremium;

    /** @var float|int|null */
    public $totalInterestRate;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'disclosedToCustomer' => YesNo::tryFrom(data_get($parameters, 'disclosedToCustomer')),
        ]));
    }
}
