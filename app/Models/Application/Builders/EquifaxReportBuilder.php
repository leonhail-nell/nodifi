<?php

declare(strict_types=1);

namespace App\Models\Application\Builders;

use App\Equifax\Enums\ReportType;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;

class EquifaxReportBuilder extends Builder
{
    public function forUser(?string $user): self
    {
        return $this->when(filled($user), fn () => $this->where('user_id', $user));
    }

    public function forReportType(?ReportType $reportType): self
    {
        return $this->when(filled($reportType), fn () => $this->where('report_type', $reportType->value));
    }

    public function forRange(?CarbonImmutable $dateFrom, ?CarbonImmutable $dateTo): self
    {
        return match (true) {
            ! is_null($dateFrom) && ! is_null($dateTo) => $this->whereBetween('created_at', [
                $dateFrom->startOfDay(),
                $dateTo->endOfDay(),
            ]),
            ! is_null($dateFrom) => $this->where('created_at', '>=', $dateFrom->startOfDay()),
            ! is_null($dateTo) => $this->where('created_at', '<=', $dateTo->endOfDay()),
            default => $this,
        };
    }
}
