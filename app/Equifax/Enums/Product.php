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

    public function description(): string
    {
        return match ($this) {
            self::ScoreSeeker => 'Small summary report that only returns credit scores.',
            self::EquifaxApply => 'In depth report of an individuals credit history.',
            self::EquifaxCommercialApply => 'In depth credit report optimised for commercial customers.',
            self::CompanyFileCurrent => 'Retrieve detailed company details to understand a company you are working with.',
            self::CompanyFileComprehensive => "Company File (Current) plus previous places of business and previous key people's details.",
            self::PPSRSearch => 'Retrieve information from the Personal Property Securities Register.',
        };
    }

    public function price(): ?Money
    {
        return match ($this) {
            self::ScoreSeeker => Money::make(2.37),
            self::EquifaxApply => Money::make(7.95),
            self::EquifaxCommercialApply => null,
            self::CompanyFileCurrent => null,
            self::CompanyFileComprehensive => null,
            self::PPSRSearch => null,
        };
    }
}
