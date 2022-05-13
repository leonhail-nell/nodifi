<?php

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\CommissionBeneficiary;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Commission extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?CommissionBeneficiary $beneficiary;

    public ?float $trail;

    public ?float $upfrontPayment;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'beneficiary' => CommissionBeneficiary::tryFrom(data_get($parameters, 'beneficiary')),
        ]));
    }
}
