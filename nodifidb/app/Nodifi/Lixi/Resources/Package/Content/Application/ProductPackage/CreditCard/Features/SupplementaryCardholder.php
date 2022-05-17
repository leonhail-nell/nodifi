<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage\CreditCard\Features;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class SupplementaryCardholder extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_SupplementaryCardholder;
}
