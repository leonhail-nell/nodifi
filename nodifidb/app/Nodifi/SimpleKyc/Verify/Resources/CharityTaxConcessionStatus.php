<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CharityTaxConcessionStatus extends FlexibleDataTransferObject
{
    public string $gstConcession;

    public string $incomeTaxExemption;

    public string $fbtRebate;

    public string $fbtExemption;
}
