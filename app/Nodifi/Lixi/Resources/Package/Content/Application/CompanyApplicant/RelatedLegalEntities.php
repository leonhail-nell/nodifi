<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\LixiDataTransferObject;

class RelatedLegalEntities extends LixiDataTransferObject
{
    public ?string $currentCustomers;

    public ?int $entityCount;
}
