<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Overview;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;

class ExistingCustomer extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $customerNumber;
}
