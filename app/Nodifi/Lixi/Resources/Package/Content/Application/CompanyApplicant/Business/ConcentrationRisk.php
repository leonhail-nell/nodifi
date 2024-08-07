<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\Business;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class ConcentrationRisk extends LixiDataTransferObject
{
    public ?string $concentrationRiskDetails;

    public ?YesNo $customerOrSupplierConcentration;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'customerOrSupplierConcentration' => YesNo::tryFrom(data_get($parameters, 'customerOrSupplierConcentration')),
        ]));
    }
}
