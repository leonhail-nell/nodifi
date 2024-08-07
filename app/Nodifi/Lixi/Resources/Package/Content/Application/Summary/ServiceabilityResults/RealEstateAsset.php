<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\LixiDataTransferObject;

class RealEstateAsset extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_RealEstateAsset;

    public function references(): array
    {
        return [
            'x_RealEstateAsset',
        ];
    }
}
