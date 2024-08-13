<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Requests;

use App\Data\CreditPapers\CreditPaperReportData;
use App\OpenApi\Builders\PropertiesBuilder;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\OpenApi\OpenApi;
use App\OpenApi\Values\Schema;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCreditPaperRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public static function openApiSchema(): Schema
    {
        return OpenApi::schema(
            class_basename(static::class),
            function (PropertiesBuilder $builder) {
                $builder->body('name')->required();
                $builder->body('reportData')->schema(CreditPaperReportData::class)->required();
            }
        );
    }

    public function rules(): array
    {
        return [
            'name' => [
                'nullable',
                'string',
            ],
            'reportData' => [
                'required',
                'array',
            ],
        ];
    }

    protected function passedValidation(): void
    {
        CreditPaperReportData::validate($this->input('reportData'));
    }
}
