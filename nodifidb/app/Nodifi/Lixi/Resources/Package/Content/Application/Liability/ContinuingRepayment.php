<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\LoanPaymentScheduleType;
use App\Nodifi\Lixi\Enum\PaymentTiming;
use App\Nodifi\Lixi\Enum\PaymentType;
use App\Nodifi\Lixi\Enum\RepaymentFrequency;
use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ContinuingRepayment extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $capitalisedInterestAmount;

    /** @var float|int|null */
    public $minimumAmount;

    /** @var float|int|null */
    public $repaymentAmount;

    public ?LoanPaymentScheduleType $loanPaymentScheduleType;

    public ?PaymentTiming $paymentTiming;

    public ?PaymentType $paymentType;

    public ?RepaymentFrequency $repaymentFrequency;

    public ?YesNo $taxDeductible;

    public ?int $remainingRepayments;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'loanPaymentScheduleType' => LoanPaymentScheduleType::tryFrom(data_get($parameters, 'loanPaymentScheduleType')),
            'paymentTiming' => PaymentTiming::tryFrom(data_get($parameters, 'paymentTiming')),
            'paymentType' => PaymentType::tryFrom(data_get($parameters, 'paymentType')),
            'repaymentFrequency' => RepaymentFrequency::tryFrom(data_get($parameters, 'repaymentFrequency')),
            'taxDeductible' => YesNo::tryFrom(data_get($parameters, 'taxDeductible')),
        ]));
    }
}
