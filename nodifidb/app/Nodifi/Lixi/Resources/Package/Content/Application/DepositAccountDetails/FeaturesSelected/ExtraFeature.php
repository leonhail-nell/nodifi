<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails\FeaturesSelected;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;

class ExtraFeature extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $description;

    public ?string $name;
}
