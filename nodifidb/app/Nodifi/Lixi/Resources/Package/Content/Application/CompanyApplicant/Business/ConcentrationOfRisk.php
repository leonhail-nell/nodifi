<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Business;

use App\Nodifi\Enum\Polar;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ConcentrationOfRisk extends FlexibleDataTransferObject
{
    public Polar $customerOrSupplierConcentration;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'customerOrSupplierConcentration' => Polar::tryFrom(data_get($parameters, 'customerOrSupplierConcentration')),
        ]));
    }
}
