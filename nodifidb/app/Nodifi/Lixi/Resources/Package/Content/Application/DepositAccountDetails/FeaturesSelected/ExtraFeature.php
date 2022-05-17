<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails\FeaturesSelected;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ExtraFeature extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $description;

    public ?string $name;
}
