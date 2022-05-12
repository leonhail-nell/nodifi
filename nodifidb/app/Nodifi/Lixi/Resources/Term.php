<?php

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Enum\Polar;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\InterestType;
use App\Nodifi\Lixi\Enum\LoanTermUnit;
use App\Nodifi\Lixi\Enum\PaymentType;
use App\Nodifi\Lixi\Enum\TotalTermType;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Term extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?InterestType $interestType;

    public ?int $interestTypeDuration;

    public ?LoanTermUnit $interestTypeUnits;

    public ?DateTimeImmutable $loanReviewDate;

    public ?Polar $ongoingTerm;

    public ?PaymentType $paymentType;

    public ?int $paymentTypeDuration;

    public ?LoanTermUnit $paymentTypeUnits;

    public ?int $totalRepayments;

    public ?int $totalTermDuration;

    public ?TotalTermType $totalTermType;

    public ?LoanTermUnit $totalTermUnits;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Term\DistinctLoanPeriod[]|null */
    public ?array $distinctLoanPeriod;

    public ?Duration $loanReviewPeriod;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'interestType' => InterestType::tryFrom(data_get($parameters, 'interestType')),
            'interestTypeUnits' => LoanTermUnit::tryFrom(data_get($parameters, 'interestTypeUnits')),
            'loanReviewDatey' => $this->parseDate(data_get($parameters, 'loanReviewDate')),
            'ongoingTerm' => Polar::tryFrom(data_get($parameters, 'ongoingTerm')),
            'paymentType' => PaymentType::tryFrom(data_get($parameters, 'paymentType')),
            'paymentTypeUnits' => LoanTermUnit::tryFrom(data_get($parameters, 'paymentTypeUnits')),
            'totalTermType' => TotalTermType::tryFrom(data_get($parameters, 'totalTermType')),
            'totalTermUnits' => LoanTermUnit::tryFrom(data_get($parameters, 'totalTermUnits')),
        ]));
    }
}
