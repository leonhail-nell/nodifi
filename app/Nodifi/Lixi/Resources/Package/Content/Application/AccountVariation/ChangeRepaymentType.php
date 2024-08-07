<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use App\Nodifi\Lixi\Enum\PaymentType;
use App\Nodifi\Lixi\LixiDataTransferObject;

class ChangeRepaymentType extends LixiDataTransferObject
{
    public ?PaymentType $repaymentType;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'repaymentType' => PaymentType::tryFrom(data_get($parameters, 'repaymentType')),
        ]));
    }
}
