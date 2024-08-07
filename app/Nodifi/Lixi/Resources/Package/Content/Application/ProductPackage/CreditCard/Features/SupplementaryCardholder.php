<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage\CreditCard\Features;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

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
