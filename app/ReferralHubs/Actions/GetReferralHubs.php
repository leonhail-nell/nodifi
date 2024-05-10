<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions;

use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\ReferralHub;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Builder;

class GetReferralHubs
{
    public function __invoke(
        ?ReferralHubLoanType $loanType = null,
        bool $hasAgreement = false,
    ): Paginator {
        return ReferralHub::orderBy('created_at', 'desc')
            // By default, only show referral hubs that are open to receiving referrals
            ->hasOpenAvailability()
            ->when($loanType, fn (Builder $query) => $query->whereJsonContains('loan_types', $loanType))
            ->paginate();
    }
}
