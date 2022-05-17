<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use App\Nodifi\Lixi\Enum\BasisForAmountRequested;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class SwitchProduct extends FlexibleDataTransferObject
{
    public ?string $x_ProductDetails;

    public ?BasisForAmountRequested $basisForAmountRequested;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'basisForAmountRequested' => BasisForAmountRequested::tryFrom(data_get($parameters, 'basisForAmountRequested')),
        ]));
    }
}
