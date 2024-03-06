<?php

declare(strict_types=1);

namespace App\Equifax\Data;

use App\Equifax\Enums\FormRequest\ReportType;
use App\Equifax\Enums\Status;
use App\Models\Application as Models;
use App\OpenApi\Builders\PropertiesBuilder;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\OpenApi\OpenApi;
use App\OpenApi\Values\Schema;
use DateTimeImmutable;
use Spatie\LaravelData\Data;

class EquifaxReport extends Data implements HasOpenApiSchema
{
    public function __construct(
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
            reportType: $equifax->report_type,
            description: $equifax->description,
            status: $equifax->status ?: Status::Pending,
            equifaxId: $equifax->equifax_id,
            createdAt: $equifax->created_at,
        );
    }

    public static function openApiSchema(): Schema
    {
        return OpenApi::schema(
            class_basename(static::class),
            function (PropertiesBuilder $builder) {
                $builder->body('reportType')->string()->example(ReportType::WhatIf->value)->required();
                $builder->body('description')->string()->example('This is a sample description')->required();
                $builder->body('status')->string()->example(Status::Pending->value);
                $builder->body('equifaxId')->string()->example('eq-010');
                $builder->body('createdAt')->string()->example('2024-02-22 01-10-01');
            }
        );
    }
}
