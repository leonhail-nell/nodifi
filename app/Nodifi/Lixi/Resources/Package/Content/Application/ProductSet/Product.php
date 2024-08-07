<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\ProductSet;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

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
