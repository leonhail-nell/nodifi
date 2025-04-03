<?php

declare(strict_types=1);

namespace App\Enablement\Enums;

use App\Enums\Concerns\TriesFromNull;
use App\Enums\FinancialMethod;
use App\Enums\GstMethod;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use RuntimeException;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum BrokerageMethod: string
{
    use TriesFromNull;

    case IncGstDollar = 'Inc GST $';

    case ExGstDollar = 'Ex GST $';

    case ExGstPercentage = 'Ex GST %';

    public static function fromFinancialMethodAndGstMethod(
        FinancialMethod $financialMethod,
        GstMethod $gstMethod,
    ): self {
        return match ([$financialMethod, $gstMethod]) {
            [FinancialMethod::Dollar, GstMethod::IncGst] => self::IncGstDollar,
            [FinancialMethod::Dollar, GstMethod::ExGst] => self::ExGstDollar,
            [FinancialMethod::Percentage, GstMethod::ExGst] => self::ExGstPercentage,
            default => throw new RuntimeException('Unsupported brokerage method.'),
        };
    }

    public function toFinancialMethod(): FinancialMethod
    {
        return match ($this) {
            self::IncGstDollar,
            self::ExGstDollar => FinancialMethod::Dollar,
            self::ExGstPercentage => FinancialMethod::Percentage,
        };
    }

    public function toGstMethod(): GstMethod
    {
        return match ($this) {
            self::ExGstDollar,
            self::ExGstPercentage => GstMethod::ExGst,
            self::IncGstDollar => GstMethod::IncGst,
        };
    }
}
