<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class NonPerson extends FlexibleDataTransferObject
{
    public string $skycId;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\TypeValue[] */
    public array $name;

    public string $entityType;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\Address[] */
    public array $addresses;

    public string $country;

    public int $ownershipTotal;

    public float $beneficialOwnership;

    public float $nonBeneficialOwnership;

    /** @var string[] */
    public array $roles;

    public string $signatory;

    public string $pepAndSanctions;

    public string $mediaCheck;

    public string $openSearch;

    /** @var string[] */
    public array $flags;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'beneficialOwnership' => (float) data_get($parameters, 'beneficialOwnership'),
            'nonBeneficialOwnership' => (float) data_get($parameters, 'nonBeneficialOwnership'),
        ] + $parameters);
    }
}
