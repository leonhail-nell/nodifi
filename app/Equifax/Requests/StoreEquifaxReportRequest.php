<?php

declare(strict_types=1);

namespace App\Equifax\Requests;

use App\Equifax\Enums\FormRequest\ReportType;
use App\Models\Application\EquifaxReport;
use App\OpenApi\Builders\PropertiesBuilder;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\OpenApi\OpenApi;
use App\OpenApi\Values\Schema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreEquifaxReportRequest extends FormRequest implements HasOpenApiSchema
{
    public function authorize()
    {
        return $this->user()->can('create', EquifaxReport::class);
    }

    public function rules()
    {
        return [
            'report_type' => [
                'required',
                new Enum(ReportType::class),
            ],
            'description' => [
                'nullable',
                'string',
            ],
        ];
    }

    public static function openApiSchema(): Schema
    {
        return OpenApi::schema(
            class_basename(static::class),
            function (PropertiesBuilder $builder) {
                $builder->body('report_type')->string()->example(ReportType::WhatIf->value)->required();
                $builder->body('description')->string()->example('This is a sample description');
            }
        );
    }
}
