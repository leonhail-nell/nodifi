<?php

declare(strict_types=1);

namespace App\Equifax\Data;

use App\Data\Data;
use App\Equifax\CompanyFileCurrent\Data\Responses\CompanyFileCurrentData;
use App\Equifax\Data\Responses\FailedEquifaxData;
use App\Equifax\Data\ScoreSeeker\Responses\ScoreSeekerData;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Equifax\Ppsr\Data\Responses\FailedPpsrData;
use App\Equifax\Ppsr\Data\Responses\PpsrDetailData;
use App\Models\Application as Models;
use App\Nodifi\MakeFile\pdf\Concerns\GeneratesPdfUrl;
use App\OpenApi\Builders\PropertiesBuilder;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\OpenApi\OpenApi;
use App\OpenApi\Values\Schema;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use League\Flysystem\AwsS3V3\AwsS3V3Adapter;
use Spatie\TypeScriptTransformer\Attributes\LiteralTypeScriptType;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class EquifaxReportData extends Data implements HasOpenApiSchema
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

    public static function openApiSchema(): Schema
    {
        return OpenApi::schema(class_basename(static::class), function (PropertiesBuilder $builder) {
            $builder->resolve(static::class);

            $builder->body('id')->example('895196208287674368');
            $builder->body('fullName')->example('Applicant Name');
            $builder->body('description')->example('This is a sample description');
            $builder->body('status')->example(Status::Complete->value);
            $builder->body('equifaxId')->example('240324-D72E8-10111');
            $builder->body('success')->example(json_encode([
                'reportType' => 'Behavioural',
                'user' => 'test user',
                'dateCreated' => '2024-03-24T16:23:24+10:30',
                'formRequest' => [
                    'fullName' => 'Applicant Name',
                    'firstGivenName' => 'Maria',
                    'familyName' => 'Joe',
                    'otherGivenName' => 'John',
                    'driversLicenceNumber' => '123ABC',
                    'gender' => 'Male',
                    'dateOfBirth' => '2000-01-01',
                    'employerName' => 'Company Name',
                    'consentAndReport' => 'Test content',
                    'currentAddress' => [
                        'unitNumber' => '12',
                        'streetNumber' => '4',
                        'streetName' => 'Hunstman',
                        'streetType' => 'Ctr',
                        'suburb' => 'Pyrmont',
                        'state' => 'NSW',
                        'postcode' => '2011',
                        'countryCode' => 'AU',
                    ],
                    'previousAddress' => [
                        'unitNumber' => '12',
                        'streetNumber' => '4',
                        'streetName' => 'Hunstman',
                        'streetType' => 'Ctr',
                        'suburb' => 'Pyrmont',
                        'state' => 'NSW',
                        'postcode' => '2011',
                        'countryCode' => 'AU',
                    ],
                    'scorecard' => [
                        'equifaxId' => '240324-D72E8-10111',
                        'scores' => [
                            'scoreCardId' => 'Comprehensive',
                            'riskOdd' => '0.66',
                            'score' => '140',
                        ],
                    ],
                    'accountType' => [
                        'code' => 'BF',
                    ],
                    'enquiryAmount' => [
                        'value' => '1500.00',
                        'currency' => '$1,500.00',
                    ],
                    'fileNumber' => 'test file',
                ],
            ]));
            $builder->body('failure')->example(json_encode([
                'title' => 'Invalid Request',
                'message' => 'Request invalid',
                'code' => 400,
            ]));
            $builder->body('createdAt')->example('2024-03-24 16:23:24');
        });
    }

    private static function success($equifax): ?Data
    {
        if ($equifax->status !== Status::Complete) {
            return null;
        }

        return match ($equifax->report_type) {
            ReportType::ScoreSeeker => ScoreSeekerData::from($equifax),
            ReportType::PpsrSearch => PpsrDetailData::from($equifax),
            ReportType::CompanyFileCurrent => CompanyFileCurrentData::fromCompanyFileCurrent($equifax->response),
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
