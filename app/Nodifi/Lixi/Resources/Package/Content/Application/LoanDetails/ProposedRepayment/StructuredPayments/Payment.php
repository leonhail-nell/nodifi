<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment\StructuredPayments;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class Payment extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $amount;

    /** @var float|int|null */
    public $capitalisedInterestAmount;

    public ?CarbonInterface $date;

    /** @var float|int|null */
    public $GSTAmount;

    public ?YesNo $GSTOnTermChargesIncluded;

    /** @var float|int|null */
    public $GSTRebateAmount;

    public ?YesNo $GSTRebateAmountReplacingPayment;

    /** @var float|int|null */
    public $stampDutyAmount;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'GSTOnTermChargesIncluded' => YesNo::tryFrom(data_get($parameters, 'GSTOnTermChargesIncluded')),
            'GSTRebateAmountReplacingPayment' => YesNo::tryFrom(data_get($parameters, 'GSTRebateAmountReplacingPayment')),
            'date' => $this->parseDate(data_get($parameters, 'date')),
        ]));
    }
}
