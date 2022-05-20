<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\EarthMovingMiningAndConstruction;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;

class ExtraFeature extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $name;

    public ?string $specification;
}
