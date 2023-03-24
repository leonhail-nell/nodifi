<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class TrusteeRole extends FlexibleDataTransferObject
{
    use ParsesDates;

    public string $role;

    public string $firstName;

    public string $middleName;

    public string $lastName;

    public string $nameUnstructured;

    public string $entity;

    public CarbonInterface $dateOfBirth;

    public int $abn;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'dateOfBirth' => $this->parseDate(data_get($parameters, 'dateOfBirth'), 'd-m-Y'),
        ] + $parameters);
    }
}
