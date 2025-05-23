<?php

declare(strict_types=1);

namespace App\Equifax\Data\Responses;

use App\Data\Data;
use App\Equifax\Enums\CollateralClass;
use App\Equifax\Enums\SearchMethod;
use App\Equifax\Enums\SerialNumberType;
use App\Equifax\Enums\Status;
use App\Equifax\Ppsr\Data\Responses\PpsrAttachmentData;
use App\Models\Application\EquifaxReport;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class PpsrEquifaxReportData extends Data
{
    public function __construct(
        public string $id,
        public ?string $externalId,
        public Status $status,
        public SearchMethod $searchMethod,
        public string $searchTerm,
        public CollateralClass $collateralClass,
        public SerialNumberType $numberType,
        public bool $validateVin,
        public string $requestedBy,
        /** @var \Illuminate\Support\Collection<\App\Equifax\Ppsr\Data\Responses\PpsrAttachmentData> */
        public Collection $attachments,
        public ?FailedEquifaxData $failedResponse,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'Y-m-d H:i:s')]
        public CarbonImmutable $createdAt,
    ) {}

    public static function fromEquifaxReport(EquifaxReport $ppsrReport): self
    {
        return new self(
            id: $ppsrReport->id,
            externalId: $ppsrReport->equifax_id,
            status: $ppsrReport->status,
            requestedBy: $ppsrReport->user?->name ?: '',
            searchMethod: SearchMethod::tryFrom($ppsrReport->form_request['searchMethod'] ?? '') ?: SearchMethod::SerialNumber,
            searchTerm: $ppsrReport->form_request['searchTerm'] ?? '',
            collateralClass: CollateralClass::tryFrom($ppsrReport->form_request['collateralClass'] ?? '') ?: CollateralClass::Unsupported,
            numberType: SerialNumberType::tryFrom($ppsrReport->form_request['numberType'] ?? '') ?: SerialNumberType::Unsupported,
            validateVin: $ppsrReport->form_request['validateVIN'] ?? false,
            attachments: $ppsrReport->ppsrDetails
                ->filter()
                ->map(PpsrAttachmentData::fromPpsrDetail(...))
                ->values(),
            failedResponse: $ppsrReport->status === Status::Failed
                ? FailedEquifaxData::fromReportTypeXml($ppsrReport->report_type, $ppsrReport->response)
                : null,
            createdAt: $ppsrReport->created_at ?: CarbonImmutable::now(),
        );
    }
}
