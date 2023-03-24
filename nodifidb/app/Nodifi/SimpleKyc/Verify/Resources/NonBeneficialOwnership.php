<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use App\Nodifi\SimpleKyc\Verify\Enums\EntityType;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class NonBeneficialOwnership extends FlexibleDataTransferObject
{
    public string $name;

    public EntityType $entityType;

    public string $ownershipPercentage;

    public Address $address;

    public string $country;

    public string $pcn;

    public int $id;

    public int $abn;

    public int $acn;

    public string $other;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'entityType' => EntityType::from(data_get($parameters, 'entityType')),
        ] + $parameters);
    }
}
