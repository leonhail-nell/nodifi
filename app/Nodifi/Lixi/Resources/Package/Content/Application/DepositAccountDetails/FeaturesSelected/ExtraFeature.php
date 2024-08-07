<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails\FeaturesSelected;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\LixiDataTransferObject;

class ExtraFeature extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $description;

    public ?string $name;
}
