<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Resources\AccountNumber;
use App\Nodifi\Lixi\Resources\Asset;

class FinancialAsset extends Asset
{
    public ?AccountNumber $accountNumber;
}
