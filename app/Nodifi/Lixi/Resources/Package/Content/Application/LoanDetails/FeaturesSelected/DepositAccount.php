<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\FeaturesSelected;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\AccountHolding;
use App\Nodifi\Lixi\LixiDataTransferObject;

class DepositAccount extends LixiDataTransferObject
{
    use Sequenced;

    public ?AccountHolding $holding;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'holding' => AccountHolding::tryFrom(data_get($parameters, 'holding')),
        ]));
    }
}
