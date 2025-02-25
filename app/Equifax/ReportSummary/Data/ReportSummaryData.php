<?php

declare(strict_types=1);

namespace App\Equifax\ReportSummary\Data;

use App\Data\Data;
use App\Equifax\Enums\Status;
use App\Equifax\Requests\EquifaxDownloadReportsCsvRequest;
use App\Nodifi\Money\Money;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Date;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ReportSummaryData extends Data
{
    public function __construct(
        public int $completed,
        public int $failed,
        public Money $cost,
    ) {}

    public static function fromRequest(EquifaxDownloadReportsCsvRequest $request): self
    {
        return new self(
            completed: self::summary($request, Status::Complete)?->count() ?: 0,
            failed: self::summary($request, Status::Failed)?->count() ?: 0,
            cost: Money::make(self::summary($request, Status::Complete)?->sum('price') ?: 0)->dividedBy(100),
        );
    }

    private static function summary(EquifaxDownloadReportsCsvRequest $request, Status $status): ?HasMany
    {
        return $request->user()?->defaultGroup?->equifaxReports()
            ->where('status', $status)
            ->whereBetween('created_at', [
                CarbonImmutable::parse($request->date('dateFrom') ?: Date::now()->startOfMonth())->startOfDay(),
                CarbonImmutable::parse($request->date('dateTo') ?: Date::now()->endOfMonth())->endOfDay(),
            ]);
    }
}
