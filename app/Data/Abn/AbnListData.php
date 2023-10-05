<?php

declare(strict_types=1);

namespace App\Data\Abn;

use Spatie\LaravelData\Data;

class AbnListData extends Data
{
    public function __construct(
        public AbnData $ABN,
        public ?AbnNameData $mainName,
        public ?AbnNameData $businessName,
        public AbnAddressData $mainBusinessPhysicalAddress,
    ) {
    }
}
