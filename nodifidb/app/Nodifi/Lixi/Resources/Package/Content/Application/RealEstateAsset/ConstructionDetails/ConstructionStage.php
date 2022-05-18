<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\ConstructionDetails;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ConstructionStage extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $stageAmount;

    public ?string $stageDescription;
}
