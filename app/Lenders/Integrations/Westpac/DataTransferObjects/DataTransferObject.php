<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Money\Money;
use Illuminate\Support\Str;
use Spatie\ArrayToXml\ArrayToXml;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

abstract class DataTransferObject extends FlexibleDataTransferObject
{
    use Makeable;

    public function attributes(): array
    {
        return [];
    }

    public function element(): string
    {
        return Str::of(static::class)->classBasename()->beforeLast('Type')->toString();
    }

    public function makeMoney(Money|string|int|float|null $input): ?Money
    {
        return is_null($input) ? null : Money::make($input);
    }

    public function toArray(): array
    {
        return collect(parent::toArray())
            ->mapWithKeys(fn ($value, $key) => [ucfirst($key) => $value])
            ->except($this->attributes())
            ->merge([
                '_attributes' => collect($this->attributes())
                    ->mapWithKeys(fn ($key) => [$key => $this->{$key}])
                    ->all(),
            ])
            ->all();
    }

    public function toXml(): string
    {
        return (new ArrayToXml($this->toArray(), $this->element()))
            ->dropXmlDeclaration()
            ->prettify()
            ->toXml();
    }
}
