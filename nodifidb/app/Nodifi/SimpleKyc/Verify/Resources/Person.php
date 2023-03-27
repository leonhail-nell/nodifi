<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Person extends FlexibleDataTransferObject
{
    public string $skycId;

    public string $firstName;

    public string $middleName;

    public string $lastName;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\Address[] */
    public array $addresses;

    public string $country;

    public float $ownershipTotal;

    public float $beneficialOwnership;

    public float $nonBeneficialOwnership;

    /** @var string[] */
    public array $roles;

    public string $dob;

    public string $signatory;

    public string $verificationId;

    public string $pepAndSanctions;

    public string $mediaCheck;

    public string $openSearch;

    /** @var string[] */
    public array $flags;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'ownershipTotal' => (float) data_get($parameters, 'ownershipTotal'),
            'beneficialOwnership' => (float) data_get($parameters, 'beneficialOwnership'),
            'nonBeneficialOwnership' => (float) data_get($parameters, 'nonBeneficialOwnership'),
        ] + $parameters);
    }
}
