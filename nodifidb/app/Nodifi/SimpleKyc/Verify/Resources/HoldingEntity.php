<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class HoldingEntity extends FlexibleDataTransferObject
{
    public string $name;

    public string $entity;

    public ?Address $address;

    public $country;

    public string $pcn;

    public string $id;

    public string $abn;

    public string $acn;

    public string $other;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'abn' => (string) data_get($parameters, 'abn', ''),
            'acn' => (string) data_get($parameters, 'acn', ''),
            'id' => (string) data_get($parameters, 'id', ''),
            'address' => data_get($parameters, 'address') ?: null,
        ] + $parameters);
    }
}
