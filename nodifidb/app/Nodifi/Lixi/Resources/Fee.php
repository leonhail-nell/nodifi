<?php

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Enum\Polar;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\FeeType;
use App\Nodifi\Lixi\Enum\FrequencyFull;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Fee extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    public ?string $x_FinancialProduct;

    public ?string $x_Security;

    public ?float $amount;

    public ?Polar $capitaliseFee;

    public ?string $description;

    public ?string $feeCode;

    public ?FrequencyFull $frequency;

    public ?float $GSTAmount;

    public ?Polar $paid;

    public ?float $stampDutyAmount;

    public ?DateTimeImmutable $startDate;

    public ?FeeType $type;

    public ?Percentage $percentage;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'capitaliseFee' => Polar::tryFrom(data_get($parameters, 'capitaliseFee')),
            'frequency' => FrequencyFull::tryFrom(data_get($parameters, 'frequency')),
            'paid' => Polar::tryFrom(data_get($parameters, 'paid')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
            'type' => FeeType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
