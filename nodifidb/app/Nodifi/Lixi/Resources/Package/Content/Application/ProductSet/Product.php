<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\ProductSet;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Product extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_FinancialProduct;
}
