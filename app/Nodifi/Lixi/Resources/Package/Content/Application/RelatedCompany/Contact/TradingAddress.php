<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Contact;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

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
