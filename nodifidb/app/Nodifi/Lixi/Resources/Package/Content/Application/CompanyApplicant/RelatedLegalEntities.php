<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RelatedLegalEntities extends FlexibleDataTransferObject
{
    public ?string $currentCustomers;

    public ?int $entityCount;
}
