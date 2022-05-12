<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\ClearingFromThisLoan;
use App\Nodifi\Lixi\Enum\LMICover;
use App\Nodifi\Lixi\Resources\AccountNumber;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Liability extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?ClearingFromThisLoan $clearingFromThisLoan;

    public ?float $clearingFromThisLoanAmount;

    public ?LMICover $lmiCover;

    public ?AccountNumber $accountNumber;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'clearingFromThisLoan' => ClearingFromThisLoan::tryFrom(data_get($parameters, 'clearingFromThisLoan')),
            'LMICover' => LMICover::tryFrom(data_get($parameters, 'LMICover')),
        ]));
    }
}
