<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment\StructuredPayments;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\YesNo;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Payment extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?DateTimeImmutable $date;

    public ?YesNo $GSTOnTermChargesIncluded;

    public ?YesNo $GSTRebateAmountReplacingPayment;

    public ?float $GSTAmount;

    public ?float $GSTRebateAmount;

    public ?float $amount;

    public ?float $capitalisedInterestAmount;

    public ?float $stampDutyAmount;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'GSTOnTermChargesIncluded' => YesNo::tryFrom(data_get($parameters, 'GSTOnTermChargesIncluded')),
            'GSTRebateAmountReplacingPayment' => YesNo::tryFrom(data_get($parameters, 'GSTRebateAmountReplacingPayment')),
            'date' => $this->parseDate(data_get($parameters, 'date')),
        ]));
    }
}
