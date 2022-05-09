<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\VendorTaxInvoice;

use App\Nodifi\Lixi\Resources\Asset as BaseAsset;

class Asset extends BaseAsset
{
    public int $sequenceNumber;

    public string $uniqueAssetIdentifier;
}
