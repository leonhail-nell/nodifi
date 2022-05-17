<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Overview\BranchSign;

use App\Nodifi\Lixi\Resources\Types\Phone;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Contact extends FlexibleDataTransferObject
{
    public ?Phone $officeFax;

    public ?Phone $officePhone;
}
