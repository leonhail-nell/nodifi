<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Contact;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class TradingAddress extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $x_Address;

    public function references(): array
    {
        return [
            'x_Address',
        ];
    }
}
