<?php

namespace App\Nodifi\Lixi;

use App\Nodifi\Lixi\Resources\Contracts\UniquelyIdentifiable;
use Illuminate\Support\Str;
use Spatie\DataTransferObject\DataTransferObjectError;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

abstract class LixiDataTransferObject extends FlexibleDataTransferObject implements UniquelyIdentifiable
{
    public function __construct(array $parameters = [])
    {
        try {
            parent::__construct($this->normalise($parameters));
        } catch (DataTransferObjectError $e) {
            throw new LixiDataTransferObjectError($e);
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
}
