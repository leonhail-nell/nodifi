<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Term;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\InterestType;
use App\Nodifi\Lixi\Enum\PaymentType;
use App\Nodifi\Lixi\Resources\Duration;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DistinctLoanPeriod extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    public ?string $x_RateComposition;

    public ?DateTimeImmutable $endDate;

    public ?InterestType $interestType;

    public ?PaymentType $paymentType;

    public ?DateTimeImmutable $startDate;

    public ?Duration $duration;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'interestType' => InterestType::tryFrom(data_get($parameters, 'interestType')),
            'paymentType' => PaymentType::tryFrom(data_get($parameters, 'paymentType')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
        ]));
    }
}
