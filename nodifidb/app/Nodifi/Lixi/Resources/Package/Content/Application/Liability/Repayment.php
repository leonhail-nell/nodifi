<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\LoanPaymentScheduleType;
use App\Nodifi\Lixi\Enum\PaymentTiming;
use App\Nodifi\Lixi\Enum\PaymentType;
use App\Nodifi\Lixi\Enum\RepaymentFrequency;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Concerns\NormalisesPaymentFrequency;

class Repayment extends LixiDataTransferObject
{
    use NormalisesPaymentFrequency {
        toMonthly as baseToMonthly;
    }
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $capitalisedInterestAmount;

    public ?YesNo $interestPayment;

    public ?LoanPaymentScheduleType $loanPaymentScheduleType;

    /** @var float|int|null */
    public $minimumAmount;

    public ?PaymentTiming $paymentTiming;

    public ?PaymentType $paymentType;

    public ?YesNo $principalPayment;

    public ?YesNo $regular;

    public ?int $remainingRepayments;

    /** @var float|int|null */
    public $repaymentAmount;

    public ?RepaymentFrequency $repaymentFrequency;

    public ?YesNo $taxDeductible;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'interestPayment' => YesNo::tryFrom(data_get($parameters, 'interestPayment')),
            'loanPaymentScheduleType' => LoanPaymentScheduleType::tryFrom(data_get($parameters, 'loanPaymentScheduleType')),
            'paymentTiming' => PaymentTiming::tryFrom(data_get($parameters, 'paymentTiming')),
            'paymentType' => PaymentType::tryFrom(data_get($parameters, 'paymentType')),
            'principalPayment' => YesNo::tryFrom(data_get($parameters, 'principalPayment')),
            'regular' => YesNo::tryFrom(data_get($parameters, 'regular')),
            'repaymentFrequency' => RepaymentFrequency::tryFrom(data_get($parameters, 'repaymentFrequency')),
            'taxDeductible' => YesNo::tryFrom(data_get($parameters, 'taxDeductible')),
        ]));
    }

    public function toMonthly(): float
    {
        return $this->baseToMonthly($this->repaymentFrequency, $this->repaymentAmount);
    }
}
