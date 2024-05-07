<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Data\Simple;

use App\Nodifi\Abr\Concerns\IsSimple;
use App\Nodifi\Abr\Data\Organisation;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class OrganisationName extends Organisation
{
    use IsSimple;
}
