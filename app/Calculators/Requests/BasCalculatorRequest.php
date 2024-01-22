<?php

declare(strict_types=1);

namespace App\Calculators\Requests;

use App\OpenApi\Builders\PropertiesBuilder;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\OpenApi\OpenApi;
use App\OpenApi\Values\Schema;
use Illuminate\Foundation\Http\FormRequest;

class BasCalculatorRequest extends FormRequest implements HasOpenApiSchema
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
                'max:100',
            ],
            'description' => [
                'string',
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
            'fiscalQuarters.*.totalSales' => [
                'required',
                'decimal:2',
                'min:0',
                'max:10000000',
            ],
            'fiscalQuarters.*.totalSalesIncludesGst' => [
                'required',
                'boolean',
            ],
            'fiscalQuarters.*.totalPurchases' => [
                'required',
                'decimal:2',
                'min:0',
                'max:10000000',
            ],
            'fiscalQuarters.*.totalPurchasesIncludesGst' => [
                'required',
                'boolean',
            ],
            'fiscalQuarters.*.adjustments' => [
                'required',
                'decimal:2',
                'min:0',
                'max:10000000',
            ],
            'fiscalQuarters.*.salariesAndWages' => [
                'required',
                'decimal:2',
                'min:0',
                'max:10000000',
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
                        $builder->body('totalSales')->string()->example('100000.00')->required();
                        $builder->body('totalSalesIncludesGst')->bool()->example(true)->required();
                        $builder->body('totalPurchases')->string()->example('50000.00')->required();
                        $builder->body('totalPurchasesIncludesGst')->bool()->example(true)->required();
                        $builder->body('adjustments')->string()->example('12000.00')->required();
                        $builder->body('salariesAndWages')->string()->example('42000.00')->required();
                    })
                );
                $builder->resolve(static::class);
            }
        );
    }
}
