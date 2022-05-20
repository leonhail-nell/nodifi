<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\ProductSet;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class Product extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $x_FinancialProduct;

    public function references(): array
    {
        return [
            'x_FinancialProduct',
        ];
    }
}
