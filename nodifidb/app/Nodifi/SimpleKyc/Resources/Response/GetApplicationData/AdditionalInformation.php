<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\DataTransferObject;

class AdditionalInformation extends DataTransferObject
{
    public ?int $courtActions;

    public ?int $enquiries;

    public ?int $collections;

    public ?int $directors;

    public ?int $directorCourtActions;

    public ?int $directorFailedBusiness;

    public ?int $tradeReferences;

    public function __construct(array $parameters)
    {
        foreach ($parameters as $key => $value) {
            $parameters[$key] = (int) $value;
        }

        parent::__construct($parameters);
    }
}
