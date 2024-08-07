<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Overview;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\LixiDataTransferObject;

class ExistingCustomer extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $customerNumber;
}
