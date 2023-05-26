<?php

declare(strict_types=1);

namespace App\DataTransferObjects;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use App\Nodifi\Concerns\Makeable;
use Illuminate\Support\Arr;
use ReflectionClass;
use ReflectionProperty;
use Spatie\DataTransferObject\DataTransferObject;

abstract class Lender extends DataTransferObject
{
    use Makeable;

    public static function fromLenderField(array $parameters): static
    {
        $lender = Arr::pull($parameters, 'lender');
        $lender = json_decode($lender ?: '', associative: true);

        return new static(
            collect((new ReflectionClass(static::class))->getProperties(ReflectionProperty::IS_PUBLIC))
                ->filter(fn (ReflectionProperty $property) => in_array(
                    BuildsFromAttributes::class,
                    class_implements($property->getType()->getName()),
                ))
                ->mapWithKeys(fn (ReflectionProperty $property) => [
                    $property->getName() => call_user_func_array(
                        [$property->getType()->getName(), 'fromAttribute'],
                        [$lender[$property->getName()] ?? [], $parameters],
                    ),
                ])
                ->all()
        );
    }
}
