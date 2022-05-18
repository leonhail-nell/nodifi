<?php

namespace App\Nodifi\Lixi\Resources\Package\Content;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\RealEstateValuationType;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RealEstateValuation extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_Asset;

    public ?string $x_Valuer;

    /** @var float|int|null */
    public $totalValuedAmount;

    public ?DateTimeImmutable $valuedDate;

    public ?RealEstateValuationType $valuationType;

    public ?string $valuerAssignedID;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'valuationType' => RealEstateValuationType::tryFrom(data_get($parameters, 'valuationType')),
            'valuedDate' => $this->parseDate(data_get($parameters, 'valuedDate')),
        ]));
    }
}
