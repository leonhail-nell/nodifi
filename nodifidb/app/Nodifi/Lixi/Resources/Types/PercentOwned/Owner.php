<?php

namespace App\Nodifi\Lixi\Resources\Types\PercentOwned;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class Owner extends LixiDataTransferObject
{
    use Sequenced;

    /** @var float|int|null */
    public $percent;

    public ?string $x_Party;

    public function references(): array
    {
        return [
            'x_Party',
        ];
    }
}
