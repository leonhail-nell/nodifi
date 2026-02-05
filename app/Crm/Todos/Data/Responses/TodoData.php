<?php

declare(strict_types=1);

namespace App\Crm\Todos\Data\Responses;

use App\Data\Data;
use App\Models\Application\Todo;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class TodoData extends Data
{
    public function __construct(
        public string $id,
        public string $text,
        public bool $completed,
    ) {}

    public static function fromTodo(Todo $todo): self
    {
        return new self(
            id: $todo->id,
            text: $todo->text,
            completed: $todo->completed
        );
    }
}
