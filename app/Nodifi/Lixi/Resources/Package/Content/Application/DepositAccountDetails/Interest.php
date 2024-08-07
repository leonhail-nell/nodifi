<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails;

use App\Nodifi\Lixi\Enum\DepositInterestPaymentType;
use App\Nodifi\Lixi\Enum\FrequencyFull;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Types\FinancialAccount;

class Interest extends LixiDataTransferObject
{
    public ?FrequencyFull $frequency;

    public ?int $frequencyInterval;

    public ?FinancialAccount $payableTo;

    public ?DepositInterestPaymentType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'frequency' => FrequencyFull::tryFrom(data_get($parameters, 'frequency')),
            'type' => DepositInterestPaymentType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
