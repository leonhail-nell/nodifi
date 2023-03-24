<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Value extends FlexibleDataTransferObject
{
    use ParsesDates;

    public string $value;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'effectiveFrom' => $this->parseDate(data_get($parameters, 'from'), 'd-m-Y'),
            'effectiveTo' => $this->parseDate(data_get($parameters, 'to'), 'd-m-Y'),
        ] + $parameters);
    }
}
