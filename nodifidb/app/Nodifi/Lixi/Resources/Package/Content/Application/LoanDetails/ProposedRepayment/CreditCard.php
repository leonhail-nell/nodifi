<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Enum\CreditCardType;
use App\Nodifi\Lixi\Enum\MmMonth;
use App\Nodifi\Lixi\Enum\YyYear;

class CreditCard extends LixiDataTransferObject
{
    public ?string $cardHolderName;

    public ?MmMonth $expiryMonth;

    public ?YyYear $expiryYear;

    public ?string $number;

    public ?CreditCardType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'expiryMonth' => MmMonth::tryFrom(data_get($parameters, 'expiryMonth')),
            'expiryYear' => YyYear::tryFrom(data_get($parameters, 'expiryYear')),
            'type' => CreditCardType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
