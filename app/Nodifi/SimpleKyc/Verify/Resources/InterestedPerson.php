<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class InterestedPerson extends FlexibleDataTransferObject
{
    use ParsesDates;

    public string $firstName;

    public string $middleName;

    public string $lastName;

    public string $nameUnstructured;

    /** @var \Illuminate\Support\Collection<int, string> */
    public Collection $roles;

    public string $ownership;

    public ?CarbonImmutable $dob;

    public Address $address;

    public string $country;

    public string $signatory;

    public string $idVerification;

    public string $proofOfAddress;

    public string $pepAndSanctions;

    public string $pcn;

    public int $id;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'dob' => $this->parseDate(data_get($parameters, 'dob'), 'd-m-Y'),
            'roles' => Str::of(data_get($parameters, 'roles', ''))->explode(', '),
        ] + $parameters);
    }
}
