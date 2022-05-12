<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\FinancialAssetType;
use App\Nodifi\Lixi\Resources\Asset;
use App\Nodifi\Lixi\Resources\FinancialAccount;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\FinancialAsset\Shares;

class FinancialAsset extends Asset
{
    public ?FinancialAssetType $type;

    public ?FinancialAccount $accountNumber;

    public ?Shares $shares;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => FinancialAssetType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
