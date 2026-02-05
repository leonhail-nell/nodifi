<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Money\Money;
use BackedEnum;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Spatie\ArrayToXml\ArrayToXml;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

abstract class DataTransferObject extends FlexibleDataTransferObject
{
    use Makeable;

    public string $UniqueID;

    public function __construct(array $parameters = [])
    {
        $this->validateParameters($parameters);

        parent::__construct(array_merge([
            'UniqueID' => Str::ulid()->toBase58(),
        ], $parameters));
    }

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }

    public function element(): string
    {
        return Str::of(static::class)->classBasename()->beforeLast('Type')->toString();
    }

    public function makeMoney(Money|string|int|float|null $input): ?Money
    {
        return is_null($input) ? null : Money::make($input);
    }

    public function messages(): array
    {
        return [];
    }

    public function rules(): array
    {
        return [];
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
            ->toXml(LIBXML_NOEMPTYTAG);
    }

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function validateParameters(array $parameters): void
    {
        Validator::validate(collect($parameters)->mapWithKeys(fn ($parameter, $name) => [
            $name => $this->prepareForValidation($parameter),
        ])->all(), $this->rules(), $this->messages());
    }

    protected function prepareForValidation(mixed $parameter): mixed
    {
        return match (true) {
            $parameter instanceof BackedEnum => $parameter->value,
            default => $parameter,
        };
    }
}
