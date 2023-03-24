<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class StatusHistory extends FlexibleDataTransferObject
{
    use ParsesDates;

    public CarbonImmutable $effectiveDate;

    public string $status;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'effectiveDate' => $this->parseDate(data_get($parameters, 'effectiveDate')),
        ] + $parameters);
    }
}
