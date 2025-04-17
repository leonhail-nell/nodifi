<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\InterestType;
use App\Nodifi\Lixi\Enum\LoanTermUnits;
use App\Nodifi\Lixi\Enum\PaymentType;
use App\Nodifi\Lixi\Enum\TotalTermType;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Types\Duration;
use BCMath\Number;
use Carbon\CarbonInterface;

class Term extends LixiDataTransferObject
{
    use ParsesDates;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Term\DistinctLoanPeriod[]|null */
    public ?array $distinctLoanPeriod;

    /** @var float|int|null */
    public $GSTOnTermCharges;

    public ?YesNo $GSTOnTermChargesCapitalised;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Term\InterestOnlyReason[]|null */
    public ?array $interestOnlyReason;

    public ?InterestType $interestType;

    public ?int $interestTypeDuration;

    public ?LoanTermUnits $interestTypeUnits;

    public ?CarbonInterface $loanReviewDate;

    public ?Duration $loanReviewPeriod;

    public ?PaymentType $paymentType;

    public ?int $paymentTypeDuration;

    public ?LoanTermUnits $paymentTypeUnits;

    public ?int $rolloverPeriodDuration;

    public ?LoanTermUnits $rolloverPeriodUnits;

    /** @var float|int|null */
    public $termChargesAmount;

    /** @var float|int|null */
    public $totalFeesAmount;

    /** @var float|int|null */
    public $totalInterestAmount;

    public ?int $totalRepayments;

    /** @var float|int|null */
    public $totalRepaymentsAmount;

    public ?int $totalTermDuration;

    public ?TotalTermType $totalTermType;

    public ?LoanTermUnits $totalTermUnits;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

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

    public function toMonths(): int
    {
        if (blank($this->totalTermDuration) || blank($this->totalTermUnits)) {
            return 0;
        }

        $base = new Number($this->totalTermDuration);

        return (int) (match (true) {
            $this->totalTermUnits->isDays() => $base->div(365)->mul(12),
            $this->totalTermUnits->isWeeks() => $base->div(52)->mul(12),
            $this->totalTermUnits->isYears() => $base->mul(12),
            default => $base,
        })->round()->__toString();
    }
}
