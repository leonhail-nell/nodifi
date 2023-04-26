<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ReportSummary extends FlexibleDataTransferObject
{
    use ParsesDates;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\Source[] */
    public array $sources;

    public string $firstName;

    public string $lastName;

    public string $nameUnstructured;

    public ?CarbonInterface $dateOfBirth;

    public Address $address;

    public string $placeOfBirth;

    public string $birthStateCountry;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'dateOfBirth' => $this->parseDate(data_get($parameters, 'dateOfBirth'), 'd-m-Y'),
        ] + $parameters);
    }
}
