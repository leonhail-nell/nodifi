<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

use App\Enums\Applications\ApplicationFormType;
use App\Models\Application\Application;
use App\Nodifi\Money\Money;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum Product: string
{
    case ScoreSeeker = 'Score Seeker';

    case EquifaxApply = 'Equifax Apply';

    case EquifaxCommercialApply = 'Equifax Commercial Apply';

    case CompanyFileCurrent = 'Company File (Current)';

    case CompanyFileComprehensive = 'Company File (Comprehensive)';

    case PPSRSearch = 'PPSR Search';

    case CompanyBeneficialOwnership = 'Company Beneficial Ownership';

    /**
     * @return \App\Equifax\Enums\Product[]
     */
    public static function availableProductsForApplication(Application $application, bool $isPerson = false): array
    {
        return match (true) {
            $application->isCommercial() && ($application->application_form_type === ApplicationFormType::Individual || $isPerson) => [
                self::EquifaxApply,
                self::EquifaxCommercialApply,
            ],
            $application->application_form_type === ApplicationFormType::Individual || $isPerson => [
                self::EquifaxApply,
            ],
            $application->application_form_type === ApplicationFormType::Business,
            $application->application_form_type === ApplicationFormType::Commercial => [
                self::CompanyFileCurrent,
                self::CompanyBeneficialOwnership,
            ],
            default => [],
        };
    }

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
            self::CompanyFileCurrent => Money::make(21.29),
            self::CompanyFileComprehensive => Money::make(33.99),
            self::PPSRSearch => Money::make(9.99),
            self::CompanyBeneficialOwnership => Money::make(42.00),
        };
    }

    public function toReportType(): ReportType
    {
        return match ($this) {
            self::EquifaxCommercialApply => ReportType::CommercialApply,
            self::EquifaxApply => ReportType::Apply,
            self::PPSRSearch => ReportType::PpsrSearch,
            self::CompanyFileCurrent => ReportType::CompanyFileCurrent,
            self::CompanyFileComprehensive => ReportType::CompanyFileComprehensive,
            self::CompanyBeneficialOwnership => ReportType::CompanyBeneficialOwnership,
            default => ReportType::ScoreSeeker,
        };
    }
}
