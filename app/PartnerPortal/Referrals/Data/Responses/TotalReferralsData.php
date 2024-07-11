<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Data\Responses;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class TotalReferralsData extends Data
{
    public function __construct(
        public int $submitted,
        public int $active,
        public int $settled,
    ) {
    }
}
