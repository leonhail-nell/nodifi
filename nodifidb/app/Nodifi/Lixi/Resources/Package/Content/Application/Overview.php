<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Enum\Polar;
use App\Nodifi\Lixi\Enum\DocType;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Overview extends FlexibleDataTransferObject
{
    public ?DocType $docType;

    public ?string $lenderApplicationReferenceNumber;

    public ?Polar $SMSFLoan;

    public ?MortgageInsurance $mortgageInsurance;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'docType' => DocType::tryFrom(data_get($parameters, 'docType')),
            'SMSFLoan' => Polar::tryFrom(data_get($parameters, 'SMSFLoan')),
        ]));
    }
}
