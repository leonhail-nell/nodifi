<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use Carbon\CarbonInterface;

final class VendorProgramType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $vendorProgramName;

    public ?string $code;

    public ?int $commonBillingDate;

    public ?CarbonInterface $expiryDate;

    public ?Enum\YesNo $isBrandingReqd;

    public ?Enum\YesNo $undisclosedlender;

    public ?string $whiteLabelLender;

    public ?Enum\YesNo $isApplicableKeepingFee;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
