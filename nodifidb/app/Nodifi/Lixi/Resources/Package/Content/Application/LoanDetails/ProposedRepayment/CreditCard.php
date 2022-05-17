<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment;

use App\Nodifi\Lixi\Enum\CreditCardType;
use App\Nodifi\Lixi\Enum\MmMonth;
use App\Nodifi\Lixi\Enum\YyYear;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CreditCard extends FlexibleDataTransferObject
{
    public ?CreditCardType $type;

    public ?MmMonth $expiryMonth;

    public ?YyYear $expiryYear;

    public ?string $cardHolderName;

    public ?string $number;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'expiryMonth' => MmMonth::tryFrom(data_get($parameters, 'expiryMonth')),
            'expiryYear' => YyYear::tryFrom(data_get($parameters, 'expiryYear')),
            'type' => CreditCardType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
