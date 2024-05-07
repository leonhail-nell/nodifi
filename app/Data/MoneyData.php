<?php

declare(strict_types=1);

namespace App\Data;

use App\Nodifi\Money\Money;
use App\OpenApi\Builders\PropertiesBuilder;
use App\OpenApi\OpenApi;
use App\OpenApi\Values\Schema;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class MoneyData extends Data
{
    public function __construct(
        public string $value,
        public string $currency,
    ) {
    }

    public static function fromValue(Money|int|float|null $value): MoneyData
    {
        return new self(
            Money::make($value)->toDecimal(),
            Money::make($value)->toDollars(),
        );
    }

    public static function openApiSchema(): Schema
    {
        return OpenApi::schema(
            class_basename(static::class),
            function (PropertiesBuilder $builder) {
                $builder->body('value')->string()->example('123.45')->required();
                $builder->body('currency')->string()->example('$123.45')->required();
            }
        );
    }
}
