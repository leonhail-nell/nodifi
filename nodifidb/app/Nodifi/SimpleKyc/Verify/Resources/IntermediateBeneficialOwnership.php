<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use App\Nodifi\SimpleKyc\Verify\Enums\EntityType;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class IntermediateBeneficialOwnership extends FlexibleDataTransferObject
{
    public string $name;

    /** @var \Illuminate\Support\Collection<int, string> */
    public Collection $roles;

    public EntityType $entityType;

    public string $ownershipPercentage;

    public ?Address $address;

    public string $country;

    public string $pepAndSanctions;

    public string $statusMediaCheck;

    public string $pcn;

    public int $id;

    public int $abn;

    public int $acn;

    public string $other;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\Source[] */
    public array $sources;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'roles' => Str::of(data_get($parameters, 'roles', ''))->explode(', '),
            'entityType' => EntityType::from(data_get($parameters, 'entityType')),
            'address' => data_get($parameters, 'address') ?: null,
        ] + $parameters);
    }
}
