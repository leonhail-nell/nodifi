<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class OfficerRole extends FlexibleDataTransferObject
{
    use ParsesDates;

    public string $firstName;

    public string $middleName;

    public string $lastName;

    public string $nameUnstructured;

    /** @var \Illuminate\Support\Collection<int, string> */
    public Collection $officerRole;

    public ?Address $residentialAddress;

    public ?CarbonInterface $dateOfBirth;

    public string $placeOfBirth;

    public ?CarbonInterface $appointedDate;

    public string $source;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'dateOfBirth' => $this->parseDate(data_get($parameters, 'dateOfBirth')),
            'appointedDate' => $this->parseDate(data_get($parameters, 'appointedDate')),
            'officerRole' => Str::of(data_get($parameters, 'officerRole', ''))->explode(', '),
            'residentialAddress' => data_get($parameters, 'residentialAddress') ?: null,
        ] + $parameters);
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
