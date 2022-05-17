<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\InterestType;
use App\Nodifi\Lixi\Enum\LoanTermUnits;
use App\Nodifi\Lixi\Enum\PaymentType;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class OriginalTerm extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?DateTimeImmutable $interestOnlyEndDate;

    public ?InterestType $interestType;

    public ?LoanTermUnits $interestTypeUnits;

    public ?LoanTermUnits $paymentTypeUnits;

    public ?LoanTermUnits $rolloverPeriodUnits;

    public ?LoanTermUnits $totalTermUnits;

    public ?PaymentType $paymentType;

    public ?int $interestTypeDuration;

    public ?int $paymentTypeDuration;

    public ?int $rolloverPeriodDuration;

    public ?int $totalTermDuration;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\OriginalTerm\DistinctLoanPeriod[]|null */
    public ?array $distinctLoanPeriod;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'interestOnlyEndDate' => $this->parseDate(data_get($parameters, 'interestOnlyEndDate')),
            'interestType' => InterestType::tryFrom(data_get($parameters, 'interestType')),
            'interestTypeUnits' => LoanTermUnits::tryFrom(data_get($parameters, 'interestTypeUnits')),
            'paymentType' => PaymentType::tryFrom(data_get($parameters, 'paymentType')),
            'paymentTypeUnits' => LoanTermUnits::tryFrom(data_get($parameters, 'paymentTypeUnits')),
            'rolloverPeriodUnits' => LoanTermUnits::tryFrom(data_get($parameters, 'rolloverPeriodUnits')),
            'totalTermUnits' => LoanTermUnits::tryFrom(data_get($parameters, 'totalTermUnits')),
        ]));
    }
}
