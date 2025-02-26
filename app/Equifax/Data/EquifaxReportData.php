<?php

declare(strict_types=1);

namespace App\Equifax\Data;

use App\Data\Data;
use App\Equifax\Data\Responses\FailedEquifaxData;
use App\Equifax\Data\ScoreSeeker\Responses\ScoreSeekerData;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Equifax\Ppsr\Data\Responses\FailedPpsrData;
use App\Equifax\Ppsr\Data\Responses\PpsrDetailData;
use App\Models\Application as Models;
use App\Nodifi\MakeFile\pdf\Concerns\GeneratesPdfUrl;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use League\Flysystem\AwsS3V3\AwsS3V3Adapter;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\TypeScriptTransformer\Attributes\LiteralTypeScriptType;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class EquifaxReportData extends Data
{
    use GeneratesPdfUrl;

    public function __construct(
        public string $id,
        public string $fullName,
        public ReportType $reportType,
        public string $description,
        public Status $status,
        public ?string $equifaxId,
        #[LiteralTypeScriptType('Array<string>')]
        public array $formRequest,
        /** @var array<string, string> */
        public ?array $links,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'Y-m-d H:i:s')]
        public CarbonImmutable $createdAt,
        public ?EquifaxResponseData $success = null,
        public ?EquifaxResponseData $failure = null,
    ) {}

    public static function fromModel(Models\EquifaxReport $equifax): self
    {
        $formRequest = $equifax->form_request;

        return new static(
            id: $equifax->id,
            fullName: match ($equifax->report_type) {
                ReportType::PpsrSearch => $equifax->user->name,
                default => Str::of(vsprintf('%s %s', [
                    $formRequest['firstGivenName'] ?? '',
                    $formRequest['familyName'] ?? '',
                ]))->squish()->toString()
            },
            reportType: $equifax->report_type,
            description: $equifax->description,
            status: $equifax->status ?: Status::Pending,
            equifaxId: $equifax->equifax_id,
            formRequest: $formRequest ?: [],
            links: [
                'pdf' => $equifax->pdf_path ? static::fileUrl($equifax->pdf_path, 10) : null,
                'download' => Storage::disk()->getAdapter() instanceof AwsS3V3Adapter && $equifax->pdf_path ? Storage::temporaryUrl($equifax->pdf_path, now()->addMinutes(5), [
                    'ResponseContentDisposition' => 'attachment',
                ]) : null,
            ],
            success: self::success($equifax),
            failure: self::failed($equifax),
            createdAt: $equifax->created_at,
        );
    }

    private static function success($equifax): ?Data
    {
        if ($equifax->status !== Status::Complete) {
            return null;
        }

        return match ($equifax->report_type) {
            ReportType::ScoreSeeker => ScoreSeekerData::from($equifax),
            ReportType::PpsrSearch => PpsrDetailData::from($equifax),
            default => null
        };
    }

    private static function failed($equifax): ?Data
    {
        if ($equifax->status !== Status::Failed) {
            return null;
        }

        return match ($equifax->report_type) {
            ReportType::PpsrSearch => FailedPpsrData::from($equifax),
            default => FailedEquifaxData::from($equifax)
        };
    }
}
