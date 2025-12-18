<?php

declare(strict_types=1);

namespace App\Crm\Deals\Data\Responses;

use App\Data\Data;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class NoteData extends Data
{
    public function __construct(
        public readonly string $heading,
        public readonly string $body,
        public readonly string $author,
        public readonly CarbonInterface $createdAt,
    ) {}
}
