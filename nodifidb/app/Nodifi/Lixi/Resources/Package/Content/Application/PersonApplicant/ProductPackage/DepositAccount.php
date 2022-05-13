<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\ProductPackage;

use App\Nodifi\Enum\Polar;
use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DepositAccount extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_DepositAccount;

    public ?Polar $alreadyExists;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'alreadyExists' => Polar::tryFrom(data_get($parameters, 'alreadyExists')),
        ]));
    }
}
