<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\AuState;
use DateTimeImmutable;

abstract class Vehicle extends Asset
{
    use ParsesDates;

    public ?string $engineID;

    public ?AuState $registeredInState;

    public ?DateTimeImmutable $registrationExpiryDate;

    public ?string $registrationNumber;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'registeredInState' => AuState::tryFrom(data_get($parameters, 'registeredInState')),
            'registrationExpiryDate' => $this->parseDate(data_get($parameters, 'registrationExpiryDate')),
        ]));
    }
}
