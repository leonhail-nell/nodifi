<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Data\Responses;

use App\Data\Data;
use App\Models\Application\ReferralHub;
use Illuminate\Support\Collection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ReferralHubData extends Data
{
    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Enums\ReferralHubs\ReferralHubLoanType>  $loanTypes
     */
    public function __construct(
        public string $id,
        public string $name,
        public Collection $loanTypes,
    ) {
    }

    public static function fromReferralHub(ReferralHub $referralHub): self
    {
        return new static(
            id: $referralHub->id,
            name: $referralHub->name,
            loanTypes: $referralHub->loan_types,
        );
    }
}
