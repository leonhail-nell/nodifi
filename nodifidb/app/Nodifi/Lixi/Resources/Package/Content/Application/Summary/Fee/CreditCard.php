<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\Fee;

use App\Nodifi\Lixi\Enum\CreditCardType;
use App\Nodifi\Lixi\Enum\MmMonth;
use App\Nodifi\Lixi\Enum\YyYear;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CreditCard extends FlexibleDataTransferObject
{
    public ?string $cardHolderName;

    public ?MmMonth $expiryMonth;

    public ?YyYear $expiryYear;

    public ?string $number;

    public ?CreditCardType $type;

    public ?string $x_CardHolder;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'expiryMonth' => MmMonth::tryFrom(data_get($parameters, 'expiryMonth')),
            'expiryYear' => YyYear::tryFrom(data_get($parameters, 'expiryYear')),
            'type' => CreditCardType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
