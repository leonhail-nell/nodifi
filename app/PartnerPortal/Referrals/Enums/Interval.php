<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum Interval: string
{
    case ThisFinancialYear = 'This Financial Year';

    case LastFinancialYear = 'Last Financial Year';

    case ThisMonth = 'This Month';

    public function start(): CarbonInterface
    {
        $year = Date::now()->month < 7 ? Date::now()->subYear()->year : Date::now()->year;
        $financialDate = Date::parse('July')->setYear($year)->firstOfMonth();

        return match ($this) {
            self::ThisFinancialYear => $financialDate->startOfDay(),
            self::LastFinancialYear => $financialDate->subYear()->startOfDay(),
            self::ThisMonth => Date::now()->startOfMonth()->startOfDay(),
        };
    }

    public function end(): CarbonInterface
    {
        return match ($this) {
            self::ThisFinancialYear => Date::now()->endOfDay(),
            self::LastFinancialYear => $this->start()->addYear()->subDay()->endOfDay(),
            self::ThisMonth => Date::now()->endOfDay()
        };
    }
}
