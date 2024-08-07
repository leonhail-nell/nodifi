<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\RealEstateValuationType;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class RealEstateValuation extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $totalValuedAmount;

    public ?RealEstateValuationType $valuationType;

    public ?CarbonInterface $valuedDate;

    /** @var float|int|null */
    public $valueRangeMaximum;

    /** @var float|int|null */
    public $valueRangeMinimum;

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
