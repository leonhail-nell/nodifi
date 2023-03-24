<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PurposeHistory extends FlexibleDataTransferObject
{
    use ParsesDates;

    public string $purpose;

    public CarbonInterface $stateDate;

    public CarbonInterface $endDate;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'stateDate' => $this->parseDate(data_get($parameters, 'stateDate'), 'd-m-Y'),
            'endDate' => $this->parseDate(data_get($parameters, 'endDate'), 'd-m-Y'),
        ] + $parameters);
    }
}
