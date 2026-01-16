<?php

declare(strict_types=1);

namespace App\Enums;

use App\Models\Application\Application;
use App\Models\Application\Lead;
use App\Nodifi\Enum\Values\LoanType;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ProductType: string
{
    case Secured = 'Secured';

    case Unsecured = 'Unsecured';

    public static function fromApplication(Application $application): self
    {
        return LoanType::tryFromNull($application->loan?->loan_type)?->isAssetFinance()
            ? self::Secured
            : self::Unsecured;
    }

    public static function fromLead(Lead $lead): self
    {
        return LoanType::tryFromNull($lead->loan_type)?->isAssetFinance()
            ? self::Secured
            : self::Unsecured;
    }
}
