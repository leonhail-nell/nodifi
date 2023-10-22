<?php

declare(strict_types=1);

namespace App\Data;

use ArrayAccess;

/**
 * @template TValue
 *
 * @implements \ArrayAccess<int, TValue>
 */
final class Set implements ArrayAccess
{
    /** @var array<int, TValue> */
    private array $table = [];

    /**
     * @param  TValue|array<TValue>  ...$values
     */
    public function __construct(...$values)
    {
        foreach ($values as $item) {
            $this->append($item);
        }
    }

    /**
     * @return array<int, TValue>
     */
    public function all(): array
    {
        return $this->table;
    }

    /**
     * @param  TValue|array<TValue>  ...$values
     */
    public function append(...$values): Set
    {
        foreach ($values as $value) {
            if (is_array($value)) {
                $this->append(...$value);

                continue;
            }

            if (! in_array($value, $this->table)) {
                $this->table[] = $value;
            }
        }

        return $this;
    }

    public function offsetExists(mixed $offset): bool
    {
        return isset($this->table[$offset]);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->table[$offset];
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        if (! in_array($value, $this->table)) {
            $this->table[$offset] = $value;
        }
    }

    public function offsetUnset(mixed $offset): void
    {
        unset($this->table[$offset]);

        $this->table = array_values($this->table);
    }
}
