<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\InterestType;
use App\Nodifi\Lixi\Enum\LoanTermUnits;
use App\Nodifi\Lixi\Enum\PaymentType;
use App\Nodifi\Lixi\Enum\TotalTermType;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Types\Duration;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Term extends FlexibleDataTransferObject
{
    use ParsesDates;

    /** @var float|int|null */
    public $GSTOnTermCharges;

    /** @var float|int|null */
    public $termChargesAmount;

    /** @var float|int|null */
    public $totalFeesAmount;

    /** @var float|int|null */
    public $totalInterestAmount;

    /** @var float|int|null */
    public $totalRepaymentsAmount;

    public ?DateTimeImmutable $loanReviewDate;

    public ?Duration $loanReviewPeriod;

    public ?InterestType $interestType;

    public ?LoanTermUnits $interestTypeUnits;

    public ?LoanTermUnits $paymentTypeUnits;

    public ?LoanTermUnits $rolloverPeriodUnits;

    public ?LoanTermUnits $totalTermUnits;

    public ?PaymentType $paymentType;

    public ?TotalTermType $totalTermType;

    public ?YesNo $GSTOnTermChargesCapitalised;

    public ?int $interestTypeDuration;

    public ?int $paymentTypeDuration;

    public ?int $rolloverPeriodDuration;

    public ?int $totalRepayments;

    public ?int $totalTermDuration;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Term\DistinctLoanPeriod[]|null */
    public ?array $distinctLoanPeriod;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Term\InterestOnlyReason[]|null */
    public ?array $interestOnlyReason;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'GSTOnTermChargesCapitalised' => YesNo::tryFrom(data_get($parameters, 'GSTOnTermChargesCapitalised')),
            'interestType' => InterestType::tryFrom(data_get($parameters, 'interestType')),
            'interestTypeUnits' => LoanTermUnits::tryFrom(data_get($parameters, 'interestTypeUnits')),
            'loanReviewDate' => $this->parseDate(data_get($parameters, 'loanReviewDate')),
            'paymentType' => PaymentType::tryFrom(data_get($parameters, 'paymentType')),
            'paymentTypeUnits' => LoanTermUnits::tryFrom(data_get($parameters, 'paymentTypeUnits')),
            'rolloverPeriodUnits' => LoanTermUnits::tryFrom(data_get($parameters, 'rolloverPeriodUnits')),
            'totalTermType' => TotalTermType::tryFrom(data_get($parameters, 'totalTermType')),
            'totalTermUnits' => LoanTermUnits::tryFrom(data_get($parameters, 'totalTermUnits')),
        ]));
    }
}
