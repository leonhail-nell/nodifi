<?php

declare(strict_types=1);

namespace App\Calculators\BusinessActivityStatements\Requests;

use App\Calculators\Requests\CalculatorInputRequest;
use App\OpenApi\Builders\PropertiesBuilder;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\OpenApi\OpenApi;
use App\OpenApi\Values\Schema;

class BasCalculatorRequest extends CalculatorInputRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'string',
                'nullable',
                'max:100',
            ],
            'description' => [
                'string',
                'nullable',
                'max:200',
            ],
            'fiscalQuarters' => [
                'required',
                'array',
                'min:1',
                'max:4',
            ],
            'fiscalQuarters.*.endDate' => [
                'required',
                'date_format:Y-m-d',
            ],
            'fiscalQuarters.*.totalSalesExGst' => [
                'required',
                'numeric',
                'min:0',
                'max:10000000000',
            ],
            'fiscalQuarters.*.gstOnSales' => [
                'required',
                'numeric',
                'min:0',
                'max:10000000000',
            ],
            'fiscalQuarters.*.totalPurchasesExGst' => [
                'required',
                'numeric',
                'min:0',
                'max:10000000000',
            ],
            'fiscalQuarters.*.gstOnPurchases' => [
                'required',
                'numeric',
                'min:0',
                'max:10000000000',
            ],
            'fiscalQuarters.*.adjustments' => [
                'required',
                'numeric',
                'min:-10000000000',
                'max:10000000000',
            ],
            'fiscalQuarters.*.salariesAndWages' => [
                'required',
                'numeric',
                'min:0',
                'max:10000000000',
            ],
        ];
    }

    public static function openApiSchema(): Schema
    {
        return OpenApi::schema(
            class_basename(static::class),
            function (PropertiesBuilder $builder) {
                $builder->body('fiscalQuarters')->min(1)->max(4)->collection()->schema(
                    OpenApi::schema('', function (PropertiesBuilder $builder) {
                        $builder->body('endDate')->string()->example('2022-01-01')->required();
                        $builder->body('totalSalesExGst')->string()->example('100000')->required();
                        $builder->body('gstOnSales')->string()->example('10000')->required();
                        $builder->body('totalPurchasesExGst')->string()->example('50000')->required();
                        $builder->body('gstOnPurchases')->string()->example('5000')->required();
                        $builder->body('adjustments')->string()->example('12000')->required();
                        $builder->body('salariesAndWages')->string()->example('42000')->required();
                    })
                );
                $builder->resolve(static::class);
            }
        );
    }
}
