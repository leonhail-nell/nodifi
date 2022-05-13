<?php

namespace App\Nodifi\Lixi\Resources\Package\Instructions\AccountCreationInstructions;

use App\Nodifi\Enum\Polar;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Submit extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?Polar $autoSettle;

    public ?DateTimeImmutable $autoSettleDate;

    public ?Polar $isAccountVariation;

    public ?Polar $isResubmission;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'autoSettle' => Polar::tryFrom(data_get($parameters, 'autoSettle')),
            'autoSettleDate' => $this->parseDate(data_get($parameters, 'autoSettleDate')),
            'isAccountVariation' => Polar::tryFrom(data_get($parameters, 'isAccountVariation')),
            'isResubmission' => Polar::tryFrom(data_get($parameters, 'isResubmission')),
        ]));
    }
}
