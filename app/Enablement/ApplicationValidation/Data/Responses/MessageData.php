<?php

declare(strict_types=1);

namespace App\Enablement\ApplicationValidation\Data\Responses;

use App\Data\Data;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class MessageData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public string $message,
        public bool $isFailure,
    ) {}

    public static function fromMessage(
        SpecificationMessage $message,
    ): self {
        return new self(
            id: $message->entity?->id ?: '',
            name: $message->name,
            message: $message->message,
            isFailure: $message->severity->isFailure(),
        );
    }
}
