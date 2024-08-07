<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\InterestType;
use App\Nodifi\Lixi\Enum\LoanTermUnits;
use App\Nodifi\Lixi\Enum\PaymentType;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class OriginalTerm extends LixiDataTransferObject
{
    use ParsesDates;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\OriginalTerm\DistinctLoanPeriod[]|null */
    public ?array $distinctLoanPeriod;

    public ?CarbonInterface $interestOnlyEndDate;

    public ?InterestType $interestType;

    public ?int $interestTypeDuration;

    public ?LoanTermUnits $interestTypeUnits;

    public ?PaymentType $paymentType;

    public ?int $paymentTypeDuration;

    public ?LoanTermUnits $paymentTypeUnits;

    public ?int $rolloverPeriodDuration;

    public ?LoanTermUnits $rolloverPeriodUnits;

    public ?int $totalTermDuration;

    public ?LoanTermUnits $totalTermUnits;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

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
