<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Contact;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class TradingAddress extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_Address;
}
