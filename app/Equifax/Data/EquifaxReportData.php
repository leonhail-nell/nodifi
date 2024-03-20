<?php

declare(strict_types=1);

namespace App\Equifax\Data;

use App\Data\Data;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Models\Application as Models;
use App\OpenApi\Builders\PropertiesBuilder;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\OpenApi\OpenApi;
use App\OpenApi\Values\Schema;
use DateTimeImmutable;

class EquifaxReportData extends Data implements HasOpenApiSchema
{
    public function __construct(
        public string $id,
        public ReportType $reportType,
        public string $description,
        public Status $status,
        public ?string $equifaxId,
        public DateTimeImmutable $createdAt,
    ) {
    }

    public static function fromModel(Models\EquifaxReport $equifax): self
    {
        return new static(
            id: $equifax->id,
            reportType: $equifax->report_type,
            description: $equifax->description,
            status: $equifax->status ?: Status::Pending,
            equifaxId: $equifax->equifax_id,
            createdAt: $equifax->created_at,
        );
    }

    public static function openApiSchema(): Schema
    {
        return OpenApi::schema(class_basename(static::class), function (PropertiesBuilder $builder) {
            $builder->resolve(static::class);

            $builder->body('id')->example('895196208287674368');
            $builder->body('description')->example('This is a sample description');
            $builder->body('equifaxId')->example('eq-010');
            $builder->body('createdAt')->example('2024-02-22 10:56:00');
        });
    }
}
