<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Name extends FlexibleDataTransferObject
{
    use ParsesDates;

    public string $name;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'effectiveFrom' => $this->parseDate(data_get($parameters, 'effectiveFrom'), 'd-m-Y'),
            'effectiveTo' => $this->parseDate(data_get($parameters, 'effectiveTo'), 'd-m-Y'),
        ] + $parameters);
    }
}
