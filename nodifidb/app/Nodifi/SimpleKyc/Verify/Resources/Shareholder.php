<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Illuminate\Support\Str;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Shareholder extends FlexibleDataTransferObject
{
    use ParsesDates;

    const ENTITY_TYPE_COMPANY = 'COMPANY';

    const ENTITY_TYPE_PERSON = 'PERSON';

    public string $firstName;

    public string $middleName;

    public string $lastName;

    public string $nameUnstructured;

    public string $entityType;

    public string $cn;

    public ?Address $address;

    public ?CarbonInterface $dateOfBirth;

    public string $classCode;

    public ?string $numOfSharesHeld;

    public string $percentageInShareClass;

    public string $beneficiallyHeld;

    public string $paid;

    public ?string $docNumber;

    public string $source;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'cn' => (string) data_get($parameters, 'cn'),
            'percentageInShareClass' => (string) data_get($parameters, 'percentageInShareClass'),
            'address' => data_get($parameters, 'address') ?: null,
            'dateOfBirth' => $this->parseDate(data_get($parameters, 'dateOfBirth'), 'd-m-Y'),
        ] + $parameters);
    }

    public function isCompany(): bool
    {
        return Str::of($this->entityType)->upper()->is(static::ENTITY_TYPE_COMPANY);
    }

    public function isPerson(): bool
    {
        return Str::of($this->entityType)->upper()->is(static::ENTITY_TYPE_PERSON);
    }

    public function sanitisedName(): string
    {
        return Str::of($this->nameUnstructured)
            ->squish()
            ->substr(0, 256)
            ->title()
            ->toString();
    }

    public function sanitisedFirstName(): string
    {
        return Str::of($this->firstName)
            ->squish()
            ->substr(0, 40)
            ->title()
            ->toString();
    }

    public function sanitisedMiddleName(): string
    {
        return Str::of($this->middleName)
            ->squish()
            ->substr(0, 40)
            ->title()
            ->toString();
    }

    public function sanitisedLastName(): string
    {
        return Str::of($this->lastName)
            ->squish()
            ->substr(0, 40)
            ->title()
            ->toString();
    }
}
