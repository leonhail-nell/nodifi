<?php

namespace App\Nodifi\Lixi;

use App\Nodifi\Lixi\Resources\Contracts\UniquelyIdentifiable;
use Illuminate\Support\Str;
use Spatie\DataTransferObject\DataTransferObjectError;
use Spatie\DataTransferObject\FlexibleDataTransferObject;
use TypeError;

abstract class LixiDataTransferObject extends FlexibleDataTransferObject implements UniquelyIdentifiable
{
    public function __construct(array $parameters = [])
    {
        try {
            parent::__construct($this->normalise($parameters));
        } catch (DataTransferObjectError $e) {
            throw new TypeError($this->parseError($e));
        }
    }

    public function identifier(): ?string
    {
        return null;
    }

    public function references(): array
    {
        return [];
    }

    public function toNodifi(): array
    {
        return $this->parseNodifi($this->all());
    }

    protected function parseNodifi(array $array): array
    {
        foreach ($array as $key => $value) {
            if ($value instanceof LixiDataTransferObject) {
                $array[$key] = $value->toNodifi();

                continue;
            }

            if (! is_array($value)) {
                continue;
            }

            $array[$key] = $this->parseNodifi($value);
        }

        return $array;
    }

    protected function normalise(array $payload): array
    {
        $result = [];

        foreach ($payload as $key => $value) {
            if (is_array($value)) {
                $value = $this->normalise($value);
            }

            if (Str::startsWith($key, '@')) {
                $key = Str::after($key, '@');
            }

            if ($key === '$') {
                $key = 'text';
            }

            if ($this->shouldFormatKey($key)) {
                $key = Str::camel($key);
            }

            $result[$key] = $value;
        }

        return $result;
    }

    /**
     * Not all package keys should be converted to camel case.
     */
    protected function shouldFormatKey(string $key): bool
    {
        if (Str::upper(Str::limit($key, 2, '')) === Str::limit($key, 2, '')) {
            return false;
        }

        if (Str::startsWith($key, 'x_')) {
            return false;
        }

        return true;
    }

    /**
     * @template TValue
     * @param  class-string<TValue>  $type
     * @return TValue[]|null
     */
    protected function arrayOfArrays(string $type, ?array $array = [])
    {
        if (empty($array)) {
            return null;
        }

        if (! array_is_multidimensional($array)) {
            $array = [$array];
        }

        return array_map(fn ($value) => new $type($value), $array);
    }

    protected function parseError(DataTransferObjectError $e): string
    {
        if (Str::startsWith($e->getMessage(), 'Invalid type:')) {
            preg_match(
                '/`(.*)` to be of type `(.*)`, instead got value `(.*)`, which is ([^\.]+)/',
                $e->getMessage(),
                $matches
            );

            [$property, $expected, $actual, $type] = collect($matches)->slice(1)->values();
            [$path, $element] = explode('::', $property);

            $element = Str::studly($element);

            if (in_array($type, ['string', 'integer', 'float', 'boolean'])) {
                $element = "@{$element}";
            }

            return vsprintf('Element `lixi.%s.%s` should be of type `%s`. Received `%s`, which is %s.', [
                str_replace('\\', '.', Str::after($path, 'App\\Nodifi\\Lixi\\Resources\\')),
                $element,
                str_replace('\\', '.', Str::after($expected, 'App\\Nodifi\\Lixi\\Resources\\')),
                $actual,
                $type,
            ]);
        }

        return 'Please check your payload and try again';
    }
}
