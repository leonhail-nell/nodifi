<?php

declare(strict_types=1);

namespace App\Enums\ReferralHubs;

enum ReferralLoanType: string
{
    case BusinessFunding = 'Business Funding';

    case CommercialAsset = 'Commercial Asset';

    case ConsumerAsset = 'Consumer Asset';

    case NovatedLease = 'Novated Lease';

    case PersonalLoan = 'Personal Loan';

    public function toReferralHubLoanType(): ReferralHubLoanType
    {
        return match ($this) {
            self::CommercialAsset => ReferralHubLoanType::CommercialAsset,
            self::ConsumerAsset => ReferralHubLoanType::ConsumerAsset,
            self::NovatedLease => ReferralHubLoanType::NovatedLease,
            self::PersonalLoan => ReferralHubLoanType::PersonalLoan,
            default => ReferralHubLoanType::BusinessFunding
        };
    }
}
