<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\FrequencyFull;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class FutureRentalIncome extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    /** @var float|int|null */
    public $grossRentalAmount;

    public ?FrequencyFull $grossRentalFrequency;

    /** @var float|int|null */
    public $netRentalAmount;

    public ?FrequencyFull $netRentalFrequency;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\FutureRentalIncome\PropertyPart[]|null */
    public ?array $propertyPart;

    public ?CarbonInterface $startDate;

    public ?string $x_Owner;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'grossRentalFrequency' => FrequencyFull::tryFrom(data_get($parameters, 'grossRentalFrequency')),
            'netRentalFrequency' => FrequencyFull::tryFrom(data_get($parameters, 'netRentalFrequency')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Owner',
        ];
    }
}
