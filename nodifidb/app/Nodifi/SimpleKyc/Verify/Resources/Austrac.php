<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Austrac extends FlexibleDataTransferObject
{
    public string $legalName;

    public string $tradingName;

    public ?Address $address;

    public int $abn;

    public int $acn;

    public string $arbn;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'address' => data_get($parameters, 'address') ?: null,
        ] + $parameters);
    }
}
