<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use App\Nodifi\Lixi\Enum\PaymentType;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ChangeRepaymentType extends FlexibleDataTransferObject
{
    public ?PaymentType $repaymentType;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'repaymentType' => PaymentType::tryFrom(data_get($parameters, 'repaymentType')),
        ]));
    }
}
