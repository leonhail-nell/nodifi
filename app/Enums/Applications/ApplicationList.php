<?php

declare(strict_types=1);

namespace App\Enums\Applications;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ApplicationList: string
{
    case Drafts = 'drafts';

    case Submissions = 'submissions';

    case Settled = 'settled';

    case Lost = 'lost';

    case Archived = 'archived';

    case CommercialLending = 'commercialLending';
}
