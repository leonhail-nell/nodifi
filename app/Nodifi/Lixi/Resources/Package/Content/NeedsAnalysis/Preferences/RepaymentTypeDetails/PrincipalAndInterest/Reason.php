<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\RepaymentTypeDetails\PrincipalAndInterest;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Reason extends LixiDataTransferObject
{
    public ?YesNo $buildUpEquityFromTheStart;

    public ?string $description;

    public ?YesNo $higherLendingLimit;

    public ?YesNo $lowerDepositRequired;

    public ?YesNo $minimiseInterestPaidOverLifeOfLoan;

    public ?YesNo $other;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'buildUpEquityFromTheStart' => YesNo::tryFrom(data_get($parameters, 'buildUpEquityFromTheStart')),
            'higherLendingLimit' => YesNo::tryFrom(data_get($parameters, 'higherLendingLimit')),
            'lowerDepositRequired' => YesNo::tryFrom(data_get($parameters, 'lowerDepositRequired')),
            'minimiseInterestPaidOverLifeOfLoan' => YesNo::tryFrom(data_get($parameters, 'minimiseInterestPaidOverLifeOfLoan')),
            'other' => YesNo::tryFrom(data_get($parameters, 'other')),
        ]));
    }
}
