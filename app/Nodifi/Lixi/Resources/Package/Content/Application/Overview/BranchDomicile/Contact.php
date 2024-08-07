<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Overview\BranchDomicile;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Types\Phone;

class Contact extends LixiDataTransferObject
{
    public ?Phone $officeFax;

    public ?Phone $officePhone;
}
