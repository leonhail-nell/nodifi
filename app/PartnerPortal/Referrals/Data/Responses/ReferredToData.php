<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Data\Responses;

use App\Data\Data;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use Illuminate\Support\Collection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ReferredToData extends Data
{
    /**
     * @param  Collection<array-key, ReferralHubLoanType>  $loanTypes
     */
    public function __construct(
        public string $id,
        public string $name,
        public Collection $loanTypes,
    ) {}

    public static function fromReferralHub(ReferralHub $referralHub): self
    {
        return new self(
            id: $referralHub->id,
            name: $referralHub->name,
            loanTypes: $referralHub->loan_types ?: collect(),
        );
    }

    public static function tryFromGroup(?Group $group): self
    {
        return new self(
            id: $group?->id ?: '',
            name: $group?->name ?: '',
            loanTypes: collect(),
        );
    }
}
