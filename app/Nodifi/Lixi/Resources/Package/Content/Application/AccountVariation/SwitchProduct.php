<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use App\Nodifi\Lixi\Enum\BasisForAmountRequested;
use App\Nodifi\Lixi\LixiDataTransferObject;

class SwitchProduct extends LixiDataTransferObject
{
    public ?BasisForAmountRequested $basisForAmountRequested;

    public ?string $x_ProductDetails;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'basisForAmountRequested' => BasisForAmountRequested::tryFrom(data_get($parameters, 'basisForAmountRequested')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_ProductDetails',
        ];
    }
}
