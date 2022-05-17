<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\FrequencyFull;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class FutureRentalIncome extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    public ?string $x_Owner;

    public ?DateTimeImmutable $startDate;

    public ?FrequencyFull $grossRentalFrequency;

    public ?FrequencyFull $netRentalFrequency;

    public ?float $grossRentalAmount;

    public ?float $netRentalAmount;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\FutureRentalIncome\PropertyPart[]|null */
    public ?array $propertyPart;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'grossRentalFrequency' => FrequencyFull::tryFrom(data_get($parameters, 'grossRentalFrequency')),
            'netRentalFrequency' => FrequencyFull::tryFrom(data_get($parameters, 'netRentalFrequency')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
        ]));
    }
}
