<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\ConstructionDetails;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\LixiDataTransferObject;

class ConstructionStage extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $stageAmount;

    public ?string $stageDescription;
}
