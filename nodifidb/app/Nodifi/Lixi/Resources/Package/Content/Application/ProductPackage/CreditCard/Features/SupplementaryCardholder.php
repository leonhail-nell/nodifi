<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage\CreditCard\Features;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class SupplementaryCardholder extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $x_SupplementaryCardholder;

    public function references(): array
    {
        return [
            'x_SupplementaryCardholder',
        ];
    }
}
