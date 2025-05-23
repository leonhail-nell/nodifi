<?php

declare(strict_types=1);

namespace App\Equifax\Data\DTO;

use App\Data\Data;
use App\Equifax\Data\Responses\FailedEquifaxData;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Models\Application\EquifaxReport;
use App\Nodifi\MakeFile\pdf\Concerns\GeneratesPdfUrl;
use Carbon\CarbonImmutable;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class BusinessReportData extends Data
{
    use GeneratesPdfUrl;

    public function __construct(
        public string $id,
        public ?string $externalId,
        public ReportType $reportType,
        public ?string $name,
        public ?string $description,
        public string $organisationName,
        public string $acn,
        public string $abn,
        public string $status,
        public ?string $reportUri,
        public ?FailedEquifaxData $failedResponse,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'Y-m-d H:i:s')]
        public CarbonImmutable $createdAt,
    ) {}

    public static function fromEquifaxReport(EquifaxReport $report): self
    {
        return new self(
            id: $report->id,
            externalId: $report->equifax_id,
            reportType: $report->report_type,
            name: $report->name,
            description: $report->description,
            status: $report->status->value,
            organisationName: data_get($report->form_request, 'organisationName', ''),
            abn: data_get($report->form_request, 'abn', ''),
            acn: data_get($report->form_request, 'acn', ''),
            reportUri: $report->pdf_path ? self::fileUrl($report->pdf_path, 10) : null,
            failedResponse: $report->status === Status::Failed
                ? FailedEquifaxData::fromReportTypeXml($report->report_type, $report->response)
                : null,
            createdAt: $report->created_at ?: CarbonImmutable::now(),
        );
    }
}
