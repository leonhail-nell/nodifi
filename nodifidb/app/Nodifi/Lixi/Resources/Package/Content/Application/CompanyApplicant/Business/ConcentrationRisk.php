<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Business;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ConcentrationRisk extends FlexibleDataTransferObject
{
    public ?YesNo $customerOrSupplierConcentration;

    public ?string $concentrationRiskDetails;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'customerOrSupplierConcentration' => YesNo::tryFrom(data_get($parameters, 'customerOrSupplierConcentration')),
        ]));
    }
}
