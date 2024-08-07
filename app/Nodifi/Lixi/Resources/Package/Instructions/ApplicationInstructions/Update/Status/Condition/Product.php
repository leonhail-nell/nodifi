<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Instructions\ApplicationInstructions\Update\Status\Condition;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Product extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_FinancialProduct;
}
