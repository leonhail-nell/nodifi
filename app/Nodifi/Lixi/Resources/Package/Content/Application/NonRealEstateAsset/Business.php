<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Enum\Kinds\Purchase;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Concerns\HasDescription;
use App\Nodifi\Lixi\Resources\Contracts\AssetDescriptor;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\Business\FinancialAnalysis;

class Business extends LixiDataTransferObject implements AssetDescriptor
{
    use HasDescription;

    public ?string $businessName;

    public ?FinancialAnalysis $financialAnalysis;

    public ?string $mainBusinessActivity;

    public function purchaseKind(): Purchase
    {
        return Purchase::otherNotListed();
    }
}
