<?php

declare(strict_types=1);

namespace App\Equifax\Data;

use App\Data\Data;
use App\Equifax\Data\ScoreSeeker\Responses\FailedScoreData;
use App\Equifax\Data\ScoreSeeker\Responses\ScoreSeekerData;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Models\Application as Models;
use App\Nodifi\MakeFile\pdf\Concerns\GeneratesPdfUrl;
use App\OpenApi\Builders\PropertiesBuilder;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\OpenApi\OpenApi;
use App\OpenApi\Values\Schema;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;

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
        /** @var array<string, string> */
        public ?array $links,
        public CarbonImmutable $createdAt,
        public ?ScoreSeekerData $success = null,
        public ?FailedScoreData $failure = null,
    ) {
    }

    public static function fromModel(Models\EquifaxReport $equifax): self
    {
        return new static(
            id: $equifax->id,
            fullName: Str::of("{$equifax->first_name} {$equifax->last_name}")->squish()->toString(),
            reportType: $equifax->report_type,
            description: vsprintf('%s %s%s', [
                $equifax->first_name,
                $equifax->last_name,
                filled($equifax->current_address) ? sprintf(' - %s', $equifax->current_address) : null,
            ]),
            status: $equifax->status ?: Status::Pending,
            equifaxId: $equifax->equifax_id,
            links: [
                'pdf' => $equifax->pdf_path ? static::fileUrl($equifax->pdf_path, 10) : null,
            ],
            success: self::success($equifax),
            failure: match ($equifax->status) {
                Status::Failed => FailedScoreData::from($equifax),
                default => null
            },
            createdAt: $equifax->created_at,
        );
    }

    private static function success($equifax): Data|null
    {
        if ($equifax->status !== Status::Complete) {
            return null;
        }

        return match ($equifax->report_type) {
            ReportType::ScoreSeeker => ScoreSeekerData::from($equifax),
            default => null
        };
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
                'accountType' => [
                    'code' => 'BF',
                ],
                'enquiryAmount' => [
                    'value' => '1500.00',
                    'currency' => '$1,500.00',
                ],
                'fileNumber' => 'test file',
                'user' => 'test user',
                'dateCreated' => '2024-03-24T16:23:24+10:30',
                'scorecard' => [
                    'equifaxId' => '240324-D72E8-10111',
                    'scores' => [
                        'scoreCardId' => 'Comprehensive',
                        'riskOdd' => '0.66',
                        'score' => '140',
                    ],
                ],
                'fullName' => 'Applicant Name',
                'address' => 'Sample address',
            ]));
            $builder->body('failure')->example(json_encode([
                'title' => 'Invalid Request',
                'message' => 'Request invalid',
                'code' => 400,
            ]));
            $builder->body('createdAt')->example('2024-03-24 16:23:24');
        });
    }
}
