<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

use App\Equifax\Enums\FormRequest\PermissionType;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ReportType: string
{
    case ScoreSeeker = 'Score Seeker';

    case CommercialApply = 'Commercial Apply';

    case Apply = 'Apply';

    case PpsrSearch = 'PPSR Search';

    case CompanyFileCurrent = 'Company File Current';

    case CompanyFileComprehensive = 'Company File Comprehensive';

    case CompanyBeneficialOwnership = 'Company Beneficial Ownership';

    public static function fromPermissionType(PermissionType $permissionType): self
    {
        return match ($permissionType) {
            PermissionType::Commercial => self::CommercialApply,
            default => self::Apply,
        };
    }

    public function toProduct(): Product
    {
        return match ($this) {
            self::CommercialApply => Product::EquifaxCommercialApply,
            self::Apply => Product::EquifaxApply,
            self::PpsrSearch => Product::PPSRSearch,
            self::CompanyFileCurrent => Product::CompanyFileCurrent,
            self::CompanyFileComprehensive => Product::CompanyFileComprehensive,
            self::CompanyBeneficialOwnership => Product::CompanyBeneficialOwnership,
            default => Product::ScoreSeeker,
        };
    }

    public function toFolderName(): string
    {
        return match ($this) {
            self::PpsrSearch => 'ppsr',
            self::CompanyBeneficialOwnership => 'cbo',
            default => 'apply',
        };
    }
}
