<?php

namespace App\Nodifi\Lixi\Resources\Package\Content;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\RealEstateValuationType;
use DateTimeImmutable;
use Carbon\CarbonImmutable;

class RealEstateValuation extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $totalValuedAmount;

    public ?RealEstateValuationType $valuationType;

    public ?CarbonImmutable $valuedDate;

    public ?string $valuerAssignedID;

    public ?string $x_Asset;

    public ?string $x_Valuer;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'valuationType' => RealEstateValuationType::tryFrom(data_get($parameters, 'valuationType')),
            'valuedDate' => $this->parseDate(data_get($parameters, 'valuedDate')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Asset',
            'x_Valuer',
        ];
    }
}
