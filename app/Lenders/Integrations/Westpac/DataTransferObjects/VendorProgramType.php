<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use Carbon\CarbonInterface;

final class VendorProgramType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $vendorProgramName;

    public ?string $code;

    public ?int $commonBillingDate;

    public ?CarbonInterface $expiryDate;

    public ?YesNo $isBrandingReqd;

    public ?YesNo $undisclosedlender;

    public ?string $whiteLabelLender;

    public ?YesNo $isApplicableKeepingFee;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
