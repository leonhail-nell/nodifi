<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment;

use App\Nodifi\Enum\Polar;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\FrequencyFull;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RegularyRepayment extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?float $amount;

    public ?string $dayOfMonth;

    public ?Polar $endOfPeriod;

    public ?DateTimeImmutable $firstRepaymentDate;

    public ?FrequencyFull $frequency;

    public ?int $frequencyInterval;

    public ?DateTimeImmutable $lastRepaymentDate;

    public ?float $minimumAmount;

    public ?int $totalRepayments;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'endOfPeriod' => Polar::tryFrom(data_get($parameters, 'endOfPeriod')),
            'firstRepaymentDate' => $this->parseDate(data_get($parameters, 'firstRepaymentDate')),
            'frequency' => FrequencyFull::tryFrom(data_get($parameters, 'frequency')),
            'lastRepaymentDate' => $this->parseDate(data_get($parameters, 'lastRepaymentDate')),
        ]));
    }
}
