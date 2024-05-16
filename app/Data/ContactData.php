<?php

declare(strict_types=1);

namespace App\Data;

use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ContactData extends Data
{
    public function __construct(
        public string $team,
        public string $image,
        public string $name,
        public string $role,
        public string $email,
        public ?string $phone,
    ) {
    }
}
