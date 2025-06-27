<?php

declare(strict_types=1);

namespace App\BankStatements\Data\BankStatementsPayload;

use Illuminate\Contracts\Support\Arrayable;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final readonly class KeyValue implements Arrayable
{
    public function __construct(
        public string|int $key,
        public mixed $value,
    ) {}

    public static function make(string|int $key, mixed $value): self
    {
        return new self($key, $value);
    }

    public function toArray()
    {
        return ['key' => $this->key, 'value' => $this->value];
    }
}
