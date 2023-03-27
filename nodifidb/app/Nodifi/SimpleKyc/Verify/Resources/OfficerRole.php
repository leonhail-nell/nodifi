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

    public string $appointedDate;

    public string $source;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'dateOfBirth' => $this->parseDate(data_get($parameters, 'dateOfBirth')),
            'officerRole' => Str::of(data_get($parameters, 'officerRole', ''))->explode(', '),
            'residentialAddress' => data_get($parameters, 'address') ?: null,
        ] + $parameters);
    }
}
