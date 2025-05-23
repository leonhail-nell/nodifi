<?php

declare(strict_types=1);

namespace App\Equifax\Data\Responses;

use App\Data\Data;
use App\Equifax\Enums\ConsentAndReport;
use App\Equifax\Enums\FormRequest\ReportMethod;
use App\Equifax\Enums\InterfaceScoreCard;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Models\Application\EquifaxReport;
use App\Nodifi\MakeFile\pdf\Concerns\GeneratesPdfUrl;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ApplyEquifaxReportData extends Data
{
    use GeneratesPdfUrl;

    public function __construct(
        public string $id,
        public ?string $externalId,
        public ReportType $reportType,
        public Status $status,
        public string $requestedBy,
        public ReportMethod $reportMethod,
        public string $fileNumber,
        public ?IndividualData $individualData,
        public ?AddressData $currentAddress,
        public ?AddressData $previousAddress,
        /** @var \Illuminate\Support\Collection<int, \App\Equifax\Enums\InterfaceScoreCard> */
        public Collection $selectedScorecards,
        public bool $creditFileConsent,
        public bool $consumerCommercialConsent,
        public ?string $reportUri,
        public ?FailedEquifaxData $failedResponse,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'Y-m-d H:i:s')]
        public CarbonImmutable $createdAt,
    ) {}

    public static function fromEquifaxReport(EquifaxReport $equifaxReport): self
    {
        return new self(
            id: $equifaxReport->id,
            externalId: $equifaxReport->equifax_id,
            reportType: $equifaxReport->report_type,
            status: $equifaxReport->status,
            requestedBy: $equifaxReport->user?->name ?: '',
            reportMethod: ReportMethod::tryFrom($equifaxReport->form_request['reportMethod'] ?? '') ?? ReportMethod::PersonalDetails,
            fileNumber: $equifaxReport->form_request['fileNumber'] ?? '',
            individualData: IndividualData::fromArray($equifaxReport->form_request ?? []),
            currentAddress: AddressData::fromArray($equifaxReport->form_request['currentAddress'] ?? []),
            previousAddress: AddressData::fromArray($equifaxReport->form_request['previousAddress'] ?? []),
            selectedScorecards: collect($equifaxReport->form_request['scorecardId'] ?? [])
                ->map(InterfaceScoreCard::from(...)),
            creditFileConsent: in_array(ConsentAndReport::Default->value, $equifaxReport->form_request['consentAndReport'] ?? []),
            consumerCommercialConsent: in_array(ConsentAndReport::ConsumerCommercial->value, $equifaxReport->form_request['consentAndReport'] ?? []),
            reportUri: $equifaxReport->pdf_path ? self::fileUrl($equifaxReport->pdf_path, 10) : null,
            failedResponse: $equifaxReport->status === Status::Failed
                ? FailedEquifaxData::fromReportTypeXml($equifaxReport->report_type, $equifaxReport->response)
                : null,
            createdAt: $equifaxReport->created_at ?: CarbonImmutable::now(),
        );
    }
}
