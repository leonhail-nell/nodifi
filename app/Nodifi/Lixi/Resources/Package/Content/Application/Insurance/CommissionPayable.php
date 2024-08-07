<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Insurance;

use App\Nodifi\Lixi\LixiDataTransferObject;

class CommissionPayable extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $amount;

    /** @var float|int|null */
    public $percentage;

    public ?string $x_Payer;

    public function references(): array
    {
        return [
            'x_Payer',
        ];
    }
}
