<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class VendorTaxInvoice extends FlexibleDataTransferObject
{
    public string $uniqueID;

    public string $x_Vendor;

    public string $invoiceNumber;

    public string $taxInvoiceDate;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\VendorTaxInvoice\Asset[] */
    public array $asset;
}
