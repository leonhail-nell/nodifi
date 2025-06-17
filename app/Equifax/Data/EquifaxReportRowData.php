<?php

declare(strict_types=1);

namespace App\Equifax\Data;

use App\Data\Data;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Models\Application\EquifaxReport;
use App\Nodifi\MakeFile\pdf\Concerns\GeneratesPdfUrl;
use Carbon\CarbonImmutable;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class EquifaxReportRowData extends Data
{
    use GeneratesPdfUrl;

    public function __construct(
        public string $id,
        public ReportType $reportType,
        public string $name,
        public string $description,
        public Status $status,
        public ?string $downloadLink,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'Y-m-d H:i:sP')]
        public CarbonImmutable $createdAt,
    ) {}

    public static function fromEquifaxReport(EquifaxReport $report): self
    {
        return new self(
            id: $report->id,
            reportType: $report->report_type,
            name: $report->name ?: '',
            description: $report->getRawOriginal('description') ?: '',
            status: $report->status,
            downloadLink: self::downloadLink($report),
            createdAt: $report->created_at ?: CarbonImmutable::now(),
        );
    }

    private static function downloadLink(EquifaxReport $report): ?string
    {
        return match (true) {
            $report->status !== Status::Complete => null,
            filled($detailFilePath = $report->ppsrDetails->first()?->file_path) => self::fileUrl($detailFilePath, 10),
            filled($report->pdf_path) => self::fileUrl($report->pdf_path, 10),
            default => null,
        };
    }
}
