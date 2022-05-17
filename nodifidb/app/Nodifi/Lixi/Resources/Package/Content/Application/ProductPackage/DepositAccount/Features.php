<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage\DepositAccount;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Features extends FlexibleDataTransferObject
{
    public ?string $productCode;

    public ?string $productName;
}
