<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\FeaturesSelected;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\AccountHolding;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DepositAccount extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?AccountHolding $holding;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'holding' => AccountHolding::tryFrom(data_get($parameters, 'holding')),
        ]));
    }
}
