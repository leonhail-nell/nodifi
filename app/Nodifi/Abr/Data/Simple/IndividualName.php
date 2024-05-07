<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Data\Simple;

use App\Nodifi\Abr\Concerns\IsSimple;
use App\Nodifi\Abr\Data\Individual;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IndividualName extends Individual
{
    use IsSimple;
}
