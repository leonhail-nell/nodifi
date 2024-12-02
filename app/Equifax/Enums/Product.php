<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

use App\Nodifi\Money\Money;

enum Product: string
{
    case ScoreSeeker = 'Score Seeker';

    case EquifaxApply = 'Equifax Apply';

    case EquifaxCommercialApply = 'Equifax Commercial Apply';

    case CompanyFileCurrent = 'Company File (Current)';

    case CompanyFileComprehensive = 'Company File (Comprehensive)';

    case PPSRSearch = 'PPSR Search';

    case CompanyBeneficialOwnership = 'Company Beneficial Ownership';

    public function description(): string
    {
        return match ($this) {
            self::ScoreSeeker => 'Small summary report that only returns credit scores.',
            self::EquifaxApply => 'In depth report of an individuals credit history.',
            self::EquifaxCommercialApply => 'In depth credit report optimised for commercial customers.',
            self::CompanyFileCurrent => 'Retrieve detailed company details to understand a company you are working with.',
            self::CompanyFileComprehensive => "Company File (Current) plus previous places of business and previous key people's details.",
            self::PPSRSearch => 'Retrieve information from the Personal Property Securities Register.',
            self::CompanyBeneficialOwnership => 'Identify individuals and people with a > 25% ownership in a company.',
        };
    }

    public function price(): ?Money
    {
        return match ($this) {
            self::ScoreSeeker => Money::make(2.37),
            self::EquifaxApply => Money::make(7.95),
            self::EquifaxCommercialApply => Money::make(14.99),
            self::CompanyFileCurrent => Money::make(21.99),
            self::CompanyFileComprehensive => Money::make(33.99),
            self::PPSRSearch => Money::make(9.99),
            self::CompanyBeneficialOwnership => Money::make(999.99),
        };
    }
}
