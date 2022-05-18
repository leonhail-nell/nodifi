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

    /** @var float|int|null */
    public $GSTAmount;

    /** @var float|int|null */
    public $GSTRebateAmount;

    /** @var float|int|null */
    public $amount;

    /** @var float|int|null */
    public $capitalisedInterestAmount;

    /** @var float|int|null */
    public $stampDutyAmount;

    public ?DateTimeImmutable $date;

    public ?YesNo $GSTOnTermChargesIncluded;

    public ?YesNo $GSTRebateAmountReplacingPayment;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'GSTOnTermChargesIncluded' => YesNo::tryFrom(data_get($parameters, 'GSTOnTermChargesIncluded')),
            'GSTRebateAmountReplacingPayment' => YesNo::tryFrom(data_get($parameters, 'GSTRebateAmountReplacingPayment')),
            'date' => $this->parseDate(data_get($parameters, 'date')),
        ]));
    }
}
