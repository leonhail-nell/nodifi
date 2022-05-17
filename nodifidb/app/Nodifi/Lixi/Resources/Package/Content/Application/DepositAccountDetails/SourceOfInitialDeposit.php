<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\SourceOfFundsType;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class SourceOfInitialDeposit extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?SourceOfFundsType $type;

    public ?float $percentage;

    public ?string $details;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => SourceOfFundsType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
