<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Title\Parcels;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

class UnitDetails extends LixiDataTransferObject
{
    use Sequenced;

    public ?int $subjectUnitEntitlement;

    public ?int $totalUnitEntitlement;

    public ?int $totalUnitsInDevelopment;
}
