<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ReportDetails extends FlexibleDataTransferObject
{
    use ParsesDates;

    public string $businessNumber;

    public string $skycReference;

    public string $customerReference;

    public ?CarbonInterface $createdOn;

    public string $userId;

    public string $userGroup;

    public string $primaryCustomer;

    public function __construct(array $parameters)
    {
        $parameters['createdOn'] = $this->parseDate(data_get($parameters, 'createdOn'), 'd/m/Y \a\t h:i A');

        parent::__construct($parameters);
    }
}
