<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use App\Nodifi\Lixi\LixiDataTransferObject;

class Arrears extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $amount;

    public ?int $numberOfMissedPayments;
}
