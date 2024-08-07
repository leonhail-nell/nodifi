<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage\DepositAccount;

use App\Nodifi\Lixi\LixiDataTransferObject;

class Features extends LixiDataTransferObject
{
    public ?string $productCode;

    public ?string $productName;
}
