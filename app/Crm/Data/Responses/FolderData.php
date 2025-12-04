<?php

declare(strict_types=1);

namespace App\Crm\Data\Responses;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class FolderData extends Data
{
    public function __construct(
        public ?string $folderId,
        public ?string $token,
    ) {}

    public static function make(
        ?string $folderId,
        ?string $token,
    ): self {
        return new self($folderId, $token);
    }
}
